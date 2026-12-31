<?php

namespace Tests\Feature;

use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function message(array $changes = []): array
    {
        return $changes + [
            'name' => 'Test Buyer', 'email' => 'buyer@example.com', 'phone' => '647-555-0123',
            'message' => 'I would like to see this home.', 'started' => Crypt::encryptString((string) (time() - 30)),
        ];
    }

    public function test_every_page_opens(): void
    {
        foreach (['/', '/properties', '/contact', '/sitemap.xml'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach (Property::all() as $property) {
            $this->get(route('properties.show', $property))->assertOk()->assertSee($property->title);
        }
        $this->get('/no-such-page')->assertNotFound()->assertSee('No home at this address');
    }

    public function test_pages_open_with_an_empty_database(): void
    {
        Property::query()->delete();
        $this->get('/')->assertOk()->assertSee('New listings are on the way');
        $this->get('/properties')->assertOk()->assertSee('Nothing matches');
    }

    #[DataProvider('filters')]
    public function test_filters(string $query, int $expected): void
    {
        $this->get('/properties?'.$query)->assertOk()->assertViewHas('properties', fn ($p) => $p->total() === $expected);
    }

    public static function filters(): array
    {
        return [
            'rent' => ['status=rent', 1],
            'one type' => ['type=single-family', 1],
            'whole group' => ['type=commercial', 14],
            'city' => ['city=Ottawa', 2],
            'price range' => ['status=sale&min_price=200,000&max_price=300,000', 7],
            'bedrooms' => ['beds=5', 1],
            'two features together' => ['features[]=sprinklers&features[]=fireplacestove', 0],
            'property id' => ['q=W14131588', 1],
            'wildcards are plain text' => ['q=%25', 0],
            'bad values are ignored' => ['type=castle&status[]=x&beds=abc&sort=zzz', 15],
            'business type' => ['use=Restaurant', 4],
            'price on request is not cheap' => ['max_price=1000', 0],
            'listing number' => ['q=X14268710', 1],
        ];
    }

    public function test_clearing_samples_keeps_real_listings(): void
    {
        $this->assertSame(0, Property::where('is_sample', true)->count());
        Property::first()->replicate()->fill(['reference' => 'SAMPLE-01', 'slug' => 'sample-01', 'is_sample' => true])->save();
        $this->artisan('listings:clear-samples')->assertSuccessful();
        $this->assertEqualsCanonicalizing(['X14268710', 'C14230888', 'X14245728', 'X14264612', 'X14269466', 'X13801044', 'W13536580', 'X14198008', 'X14234154', 'N13853336', 'X13827384', 'X14194366', 'X14101088', 'W14131588', 'X13713042'], Property::pluck('reference')->all());
        $this->get('/')->assertOk()->assertSee('4140 Walker Rd 3');
    }

    public function test_real_listing_comes_first_and_shows_its_details(): void
    {
        $this->get('/')->assertViewHas('latest', fn ($l) => $l->first()->reference === 'X14268710');
        $this->get(route('properties.show', Property::firstWhere('reference', 'X14268710')))
            ->assertSee(['$489,000', 'Windsor, Essex, Ontario N8W 3T5', 'Royalty Fee: 9%', '015602623', 'CE599779 CITY OF WINDSOR', 'Without Property', 'Sprinklers', 'Security Features', 'RealtorJP07@gmail.com', 'See all 19 photos'])
            ->assertDontSee('noindex');
    }

    public function test_toronto_listing_has_its_text_and_no_map(): void
    {
        $this->get(route('properties.show', Property::firstWhere('reference', 'C14230888')))
            ->assertSee(['$289,000', 'Toronto C01, Bay Street Corridor, Toronto, Ontario M5B 2H1', '$0 (2026) T.M.I.', 'TORONTO , CITY OF TORONTO', 'San+Storm', 'See all 10 photos'])
            ->assertDontSee(['data-map', '>0 seats<'], false);

        // A listing with map numbers does show one.
        $mapped = Property::firstWhere('reference', 'X14268710');
        $mapped->update(['latitude' => 42.25, 'longitude' => -83.0]);
        $this->get(route('properties.show', $mapped))->assertSee('data-map', false);
    }

    public function test_sold_listing_is_marked_and_comes_after_available_ones(): void
    {
        $this->travelTo('2026-12-29 12:00');
        $sold = Property::firstWhere('reference', 'X13801044');
        $this->assertSame([52, false, 'Sold'], [$sold->days_on_market, $sold->is_new, $sold->status_label]);
        $this->get(route('properties.show', $sold))->assertSee(['$45,000', 'List $119,000', '11/09/2026', 'Looking for something similar?'])
            ->assertDontSee('data-map', false);

        $ottawa = Property::firstWhere('reference', 'X14245728');
        $this->assertSame([20, true, 'For sale'], [$ottawa->days_on_market, $ottawa->is_new, $ottawa->status_label]);
        $this->assertSame(['X14268710', 'X14269466', 'X14264612', 'X14245728', 'X14234154'], Property::published()->newest()->take(5)->pluck('reference')->all());
    }

    public function test_the_listings_from_the_shared_link(): void
    {
        $this->travelTo('2026-12-29 12:00');
        $see = [
            'W13536580' => [174, ['Contact for price', 'For rent', 'Sub-lease', '155.91 x 470.33 Feet']],
            'X14198008' => [39, ['$139,000', '333100027', 'Durham/Broadway']],
            'X14234154' => [25, ['$195,000', '/ 2025', '37 x 105 Feet']],
            'N13853336' => [88, ['$229,000', 'Sold conditional', 'Food Court Outlet']],
            'X13827384' => [95, ['$239,000', '081350433', 'SUNDAY 4 P.M TO 8 P.M']],
            'X13713042' => [125, ['$239,000', 'St. Catharines, 461 - Glendale/Glenridge', '463420068', 'Mall hours', 'Elec Forced Air']],
            'X14194366' => [40, ['$249,000', 'GM[1362]H(18.5)', 'WaterfrontYN']],
            'X14101088' => [69, ['$289,000', 'Main cross roads: Wellington S', '1254 Sq Ft']],
            'W14131588' => [60, ['$1,069,000', '3+3', '1100-1500', 'Prim Bdrm', '5.35 m x 3.62 m', 'B/I Dishwasher', 'Washroom Info']],
        ];
        foreach ($see as $reference => [$days, $text]) {
            $property = Property::firstWhere('reference', $reference);
            $this->assertSame($days, $property->days_on_market, $reference);
            $this->get(route('properties.show', $property))->assertOk()->assertSee($text)->assertDontSee('$0/month');
        }
        $this->assertSame(['Bakery', 'Food Court Outlet', 'Pizzeria', 'Restaurant'], Property::businessTypes());
        $this->get('/properties?use=Pizzeria')->assertSee('Pizzeria businesses')->assertDontSee('Teriyaki');
        $this->assertStringContainsString('3+3 beds', implode(',', Property::firstWhere('reference', 'W14131588')->facts));
    }

    public function test_tecumseh_listing_has_its_text(): void
    {
        $this->travelTo('2026-12-29 12:00');
        $tecumseh = Property::firstWhere('reference', 'X14269466');
        $this->assertSame([8, true], [$tecumseh->days_on_market, $tecumseh->is_new]);
        $this->get(route('properties.show', $tecumseh))
            ->assertSee(['$289,000', 'Tecumseh, Tecumseh, Essex, Ontario N8N 3N7', '752710015', 'R912513; TECUMSEH', 'In Addition To', 'Sprinklers', 'Security Features'])
            ->assertDontSee('data-map', false);
    }

    public function test_waterloo_listing_and_photo_arrows(): void
    {
        $this->travelTo('2026-12-29 12:00');
        $waterloo = Property::firstWhere('reference', 'X14264612');
        $this->assertSame([13, 17], [$waterloo->days_on_market, $waterloo->images->count()]);
        $this->get(route('properties.show', $waterloo))
            ->assertSee(['$179,000', 'Waterloo, Waterloo, Ontario N2K 4C9', 'Pizzeria', '222990278', 'Commercial C4', 'See all 17 photos', 'Previous photo', 'Next photo'])
            ->assertDontSee('data-map', false);
        // One photo: nothing to move through.
        $this->get(route('properties.show', Property::firstWhere('reference', 'X14245728')))->assertDontSee('Next photo');
    }

    public function test_new_listing_from_the_template(): void
    {
        $root = sys_get_temp_dir().'/listings-'.uniqid();
        File::makeDirectory($root.'/my-home', recursive: true);
        $template = File::get(base_path('listings/_template/listing.txt'));

        // Unfilled: refused, with a reason for each empty field.
        File::put($root.'/my-home/listing.txt', $template);
        $this->artisan('listings:sync', ['--path' => $root])->assertFailed()->expectsOutputToContain('"Title" is empty');

        // Filled in the way Notepad saves it: hidden mark, Windows line endings.
        $filled = strtr($template, ["Title:\n" => "Title: 12 Test Ave\n", "Listing number:\n" => "Listing number: T1\n", "\nType:\n" => "\nType: Single Family\n",
            "Price:\n" => "Price: \$1,250,000\n", "City:\n" => "City: Brampton\n", "Listed on:\n" => "Listed on: 2026-12-01\n", "Bedrooms:\n" => "Bedrooms: 4\n", "like.\n" => "like.\nA bright home.\n", "Map: no\n" => "Map: 43.7, -79.7\n"]);
        File::put($root.'/my-home/listing.txt', "\xEF\xBB\xBF".str_replace("\n", "\r\n", $filled));
        $this->artisan('listings:sync', ['--path' => $root])->assertSuccessful();
        $home = Property::firstWhere('reference', 'T1');
        $this->assertSame([1250000, 4, 'single-family', 43.7], [$home->price, $home->bedrooms, $home->type->value, $home->latitude]);
        $this->get(route('properties.show', $home))->assertOk()->assertSee('data-map', false)
            ->assertSee('Bedrooms')->assertSee('A bright home.')
            ->assertDontSee(['Legal Description', 'Paste the description', 'becomes a table', 'Security Features']);

        // Syncing again updates it; hiding takes it off the site.
        File::put($root.'/my-home/listing.txt', str_replace('Show on site: yes', 'Show on site: no', $filled));
        $this->artisan('listings:sync', ['--path' => $root])->assertSuccessful();
        $this->assertSame(1, Property::where('reference', 'T1')->count());
        $this->get(route('properties.show', $home))->assertNotFound();

        // A bad line is named, and nothing is changed.
        File::put($root.'/my-home/listing.txt', str_replace(['Price: $1,250,000', 'City:'], ['Price: call us', 'Citty:'], $filled));
        $this->artisan('listings:sync', ['--path' => $root])->assertFailed()->expectsOutputToContain('"Citty" is not a field I know');
        $this->assertSame(1250000, $home->fresh()->price);
        File::deleteDirectory($root);
    }

    public function test_hidden_listing_is_not_reachable(): void
    {
        $property = Property::first();
        $property->update(['published_at' => null]);
        $this->get(route('properties.show', $property))->assertNotFound();
    }

    public function test_enquiry_is_saved_and_emailed(): void
    {
        Mail::fake();
        $property = Property::first();
        $this->post('/contact', $this->message(['property_id' => $property->id]))->assertSessionHas('sent');

        $this->assertDatabaseHas('inquiries', ['email' => 'buyer@example.com', 'property_id' => $property->id]);
        $this->assertNotNull(Inquiry::first()->emailed_at);
        Mail::assertSent(InquiryReceived::class, fn ($mail) => $mail->hasTo('RealtorJP07@gmail.com')
            && $mail->hasReplyTo('buyer@example.com') && str_contains($mail->render(), $property->reference));
    }

    public function test_the_receiving_inbox_is_never_shown(): void
    {
        Mail::fake();
        config(['agent.inquiry_email' => 'private@example.com']);
        foreach (['/', '/contact', '/properties', route('properties.show', Property::first())] as $url) {
            $this->get($url)->assertDontSee('private@example.com')->assertSee('RealtorJP07@gmail.com');
        }
        $this->post('/contact', $this->message());
        Mail::assertSent(InquiryReceived::class, fn ($mail) => $mail->hasTo('private@example.com'));
    }

    public function test_enquiry_is_kept_when_email_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('mail server down'));
        $this->post('/contact', $this->message())->assertSessionHas('sent');
        $this->assertNull(Inquiry::sole()->emailed_at);
    }

    public function test_bad_enquiry_is_refused(): void
    {
        $this->post('/contact', $this->message(['name' => '', 'email' => 'nope', 'message' => 'hi', 'phone' => 'abc', 'preferred_date' => '2020-01-01']))
            ->assertSessionHasErrors(['name', 'email', 'message', 'phone', 'preferred_date']);
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_spam_is_dropped(): void
    {
        Mail::fake();
        $this->post('/contact', $this->message(['website' => 'http://spam.test']));
        $this->post('/contact', $this->message(['started' => Crypt::encryptString((string) time())]));
        $this->post('/contact', $this->message(['started' => null]));
        $this->assertDatabaseCount('inquiries', 0);
        Mail::assertNothingSent();
    }

    public function test_too_many_enquiries_are_limited(): void
    {
        Mail::fake();
        for ($i = 0; $i < 6; $i++) {
            $this->post('/contact', $this->message())->assertSessionHasNoErrors();
        }
        $this->post('/contact', $this->message())->assertSessionHasErrors('limit');
        $this->assertDatabaseCount('inquiries', 6);
    }
}

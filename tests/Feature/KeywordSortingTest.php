<?php

use App\Models\Keyword;
use App\Models\User;

it('lists keywords by highest CPC first', function () {
    $this->actingAs(User::factory()->create());

    Keyword::create(['keyword' => 'lowest-cpc', 'cpc' => 1.25]);
    Keyword::create(['keyword' => 'highest-cpc', 'cpc' => 25.50]);
    Keyword::create(['keyword' => 'middle-cpc', 'cpc' => 8.00]);
    Keyword::create(['keyword' => 'no-cpc']);

    $this->get(route('keywords.index'))
        ->assertOk()
        ->assertSeeInOrder(['highest-cpc', 'middle-cpc', 'lowest-cpc', 'no-cpc']);
});
<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_valid_enquiry_is_stored(): void
    {
        $this->post('/contact', [
            'name' => 'Ada Obi',
            'email' => 'ada@example.com',
            'topic' => 'Admissions',
            'message' => 'When does the next intake begin?',
        ])->assertRedirect(route('contact').'#enquiry')
            ->assertSessionHas('enquiry_sent');

        $this->assertDatabaseHas('enquiries', ['email' => 'ada@example.com', 'topic' => 'Admissions']);
    }

    public function test_an_invalid_enquiry_is_rejected(): void
    {
        $this->from('/contact')->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'topic' => 'Something else',
            'message' => 'short',
        ])->assertRedirect('/contact')
            ->assertSessionHasErrors(['name', 'email', 'topic', 'message']);

        $this->assertSame(0, Enquiry::count());
    }
}

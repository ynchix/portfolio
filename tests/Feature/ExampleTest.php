<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->withoutVite();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Kyra Sydney Anos');
        $response->assertSee('about / kyra');
        $response->assertSee('Right now, I’m growing my foundations');
        $response->assertSee('Made with others');
        $response->assertSee('images/emong-blood.jpeg');
        $response->assertSee('images/pulsodsph.png');
        $response->assertSee('images/cultural-landmark-explorer.png');
        $response->assertSee('Emong Blood donation campaign artwork');
        $response->assertSee('PulsoDSPH administrator sign-in screen');
        $response->assertSee('Cultural Landmark Explorer featuring a Cambodian landmark');
        $response->assertSee('My toolkit');
        $response->assertSee('Frontend');
        $response->assertSee('React');
        $response->assertSee('Laravel');
        $response->assertSee('PHP');
        $response->assertSee('MySQL');
        $response->assertSee('VS Code');
        $response->assertSee('Python');
        $response->assertSee('Machine Learning');
        $response->assertSee('<details class="skills-additional">', false);
        $response->assertSee('<summary class="skills-additional-toggle">', false);
        $response->assertSee('More about my skills');
        $response->assertSee('Web foundations');
        $response->assertSee('HTML & CSS');
        $response->assertSee('UI/UX & design');
        $response->assertSee('Creative media');
        $response->assertSee('Student leadership');
        $response->assertSee('Effective communication');
        $response->assertSee('Critical thinking');
        $response->assertSee('Adaptability');
        $response->assertSee('Time management');
        $response->assertSee('Basic Mandarin');
        $response->assertSee('education, community & the in-between');
        $response->assertSee('2024 — PRESENT');
        $response->assertSee('Davao del Sur State College');
        $response->assertSee('Currently pursuing higher education in IT');
        $response->assertSee('Senior High School — HUMSS Strand');
        $response->assertSee('Digos City Senior High School');
        $response->assertSee('Leadership Award');
        $response->assertSee('Junior High School — SPFL Mandarin Program');
        $response->assertSee('Digos City National High School');
        $response->assertSee('Ramon Magsaysay Central Elementary School');
        $response->assertSee('WITH HONORS');
        $response->assertSee('campus leadership');
        $response->assertSee('Local Student Council Secretary');
        $response->assertSee('Technical Head');
        $response->assertSee('Explore my portfolio');
        $response->assertSee('media/kyra-intro.mp4');
        $response->assertSee('media/matilda.mp3');
    }
}

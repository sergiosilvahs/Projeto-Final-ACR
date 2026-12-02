<?php

namespace Tests\Feature;

use App\Mail\MensagemContacto;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactoTest extends TestCase
{
    public function test_contact_form_sends_a_message_to_the_configured_address(): void
    {
        Mail::fake();

        $this->post(route('contacto.store'), [
            'nome' => 'Ana Exemplo',
            'email' => 'ana@example.com',
            'mensagem' => 'Gostaria de saber mais sobre os cafés.',
        ])->assertRedirect();

        Mail::assertSent(MensagemContacto::class, fn (MensagemContacto $mail) => $mail->email === 'ana@example.com');
    }
}

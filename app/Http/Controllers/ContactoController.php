<?php

namespace App\Http\Controllers;

use App\Mail\MensagemContacto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactoController extends Controller
{
    public function index()
    {
        return view('contacto.index');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|min:3|max:80',
            'email' => 'required|email|max:254',
            'mensagem' => 'required|min:10|max:2000',
        ], [
            'nome.required' => 'Indica o teu nome.',
            'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'email.required' => 'Indica o teu email.',
            'email.email' => 'Introduz um email válido.',
            'email.max' => 'O email não pode ultrapassar 254 caracteres.',
            'mensagem.required' => 'Escreve uma mensagem.',
            'mensagem.min' => 'A mensagem deve ter pelo menos 10 caracteres.',
        ]);
        Mail::to(config('mail.contact_address'))->send(new MensagemContacto(
            $dados['nome'],
            $dados['email'],
            $dados['mensagem'],
        ));

        $estado = config('mail.default') === 'log'
            ? 'Mensagem registada no log local do projeto.'
            : 'Mensagem enviada com sucesso.';

        return back()->with('status', $estado);
    }
}

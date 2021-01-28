<?php

use Illuminate\Support\Facades\Mail;

// envia emails para o usuário
function sendMailToUser($type, $data, $attachment = null) {
    $mail_to_name = null;
    $mail_to_address = null;
    $mail_subject = null;

    switch ($type) {
        case 'mail-solprorrogacao':
            $mail_to_name = env('MAIL_SOLPRORROGACAO_TO_NAME');
            $mail_to_address = env('MAIL_SOLPRORROGACAO_TO_ADDRESS');
            $mail_subject = env('MAIL_SOLPRORROGACAO_SUBJECT');
        break;

        case 'mail-solpagamento':
            $mail_to_name = env('MAIL_SOLPAGAMENTO_TO_NAME');
            $mail_to_address = env('MAIL_SOLPAGAMENTO_TO_ADDRESS');
            $mail_subject = env('MAIL_SOLPAGAMENTO_SUBJECT');
        break;

        case 'mail-solprotesto':
            $mail_to_name = env('MAIL_SOLPROTESTO_TO_NAME');
            $mail_to_address = env('MAIL_SOLPROTESTO_TO_ADDRESS');
            $mail_subject = env('MAIL_SOLPROTESTO_SUBJECT');
        break;

        case 'mail-rca':
            $mail_to_name = env('MAIL_RCA_TO_NAME');
            $mail_to_address = env('MAIL_RCA_TO_ADDRESS');
            $mail_subject = env('MAIL_RCA_SUBJECT') . ' - ' . $data['ESTADO'];
        break;
    }

    Mail::send($type, $data, function($message) use ($mail_to_name, $mail_to_address, $mail_subject, $attachment) {
        $message->to($mail_to_address, $mail_to_name);
        $message->subject($mail_subject);

        if ($attachment) {
            $message->attach($attachment);
        }
    });
}

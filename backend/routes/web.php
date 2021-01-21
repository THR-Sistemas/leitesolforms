<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

// rotas públicas
$router->group(['prefix' => 'api'], function ($router) {
    // lista os motivos de prorrogação
    $router->get('/solprorrogacao/motivo', function (Request $request) {
        $data = DB::table('MOTIVO_SOL_PRORROGACAO')->get();

        return $data;
    });

    // lista os motivos de protesto
    $router->get('/solprotesto/motivo', function (Request $request) {
        $data = DB::table('MOTIVO_SOL_PROTESTO')->get();

        return $data;
    });

    // lista munícipios por UF
    $router->get('/municipio/{uf}', function (Request $request, $uf) {
        $data = DB::table('MUNICIPIO')->where('UF', $uf)->get();

        return $data;
    });

    // cria uma solicitação de prorrogação
    $router->post('/solprorrogacao', function (Request $request) {
        $fields = $request->only([
            'CNPJ',
            'RAZAO_SOCIAL',
            'NOTA_FISCAL',
            'NOTA_FISCAL_SERIE',
            'DATA_VENCIMENTO_ORIGINAL',
            'ID_MOTIVO_SOL_PRORROGACAO',
            'CONTATO',
            'TELEFONE',
            'EMAIL',
            'JUSTIFICATIVA'
        ]);

        $this->validate($request, [
            'CNPJ' => 'required',
            'RAZAO_SOCIAL' => 'required',
            'NOTA_FISCAL' => 'required',
            'DATA_VENCIMENTO_ORIGINAL' => 'required|date_format:d/m/Y|after:today',
            'CONTATO' => 'required',
            'TELEFONE' => 'required',
            'EMAIL' => 'required|email',
            'JUSTIFICATIVA' => 'required',
            'ID_MOTIVO_SOL_PRORROGACAO' => 'required'
        ]);

        $data = array_merge($fields, [
            'ID_STATUS_SOLICITACAO' => 1,
            'CREATED_AT' => \Carbon\Carbon::now(new DateTimeZone('America/Sao_Paulo')),
            'UPDATED_AT' => \Carbon\Carbon::now(new DateTimeZone('America/Sao_Paulo'))
        ]);

        $id = DB::table('SOL_PRORROGACAO')->insertGetId($data);

        $data = array_merge(['ID_SOL_PRORROGACAO' => $id], $data);

        $mail_to_name = env('MAIL_SOLPRORROGACAO_TO_NAME');
        $mail_to_address = env('MAIL_SOLPRORROGACAO_TO_ADDRESS');
        $mail_subject = env('MAIL_SOLPRORROGACAO_SUBJECT');

        Mail::send('mail-solprorrogacao', $data, function($message) use ($mail_to_name, $mail_to_address, $mail_subject) {
            $message->to($mail_to_address, $mail_to_name);
            $message->subject($mail_subject);
        });

        return $data;
    });

    // cria uma solicitação de pagamento
    $router->post('/solpagamento', function (Request $request) {
        $fields = $request->only([
            'CNPJ',
            'RAZAO_SOCIAL',
            'NOTA_FISCAL',
            'NOTA_FISCAL_SERIE',
            'DATA_EMISSAO',
            'VALOR',
            'CONTATO',
            'TELEFONE',
            'EMAIL',
            'BANCO',
            'AGENCIA',
            'CONTA_CORRENTE',
            'FILE_NFD'
        ]);

        $this->validate($request, [
            'CNPJ' => 'required',
            'RAZAO_SOCIAL' => 'required',
            'NOTA_FISCAL' => 'required',
            'DATA_EMISSAO' => 'required|date_format:d/m/Y',
            'VALOR' => 'required',
            'CONTATO' => 'required',
            'TELEFONE' => 'required',
            'EMAIL' => 'required|email',
            'BANCO' => 'required',
            'AGENCIA' => 'required',
            'CONTA_CORRENTE' => 'required',
            'FILE_NFD' => 'required'
        ]);

        $file = $request->file('FILE_NFD');
        $fileName = uniqid() . '_' . $file->getClientOriginalName();
        $destinationPath = 'uploads' . DIRECTORY_SEPARATOR . 'NFD';
        $file->move($destinationPath, $fileName);

        $data = array_merge($fields, [
            'FILE_NFD' => $fileName,
            'ID_STATUS_SOLICITACAO' => 1,
            'CREATED_AT' => \Carbon\Carbon::now(new DateTimeZone('America/Sao_Paulo')),
            'UPDATED_AT' => \Carbon\Carbon::now(new DateTimeZone('America/Sao_Paulo'))
        ]);

        $id = DB::table('SOL_PAGAMENTO')->insertGetId($data);

        $data = array_merge(['ID_SOL_PAGAMENTO' => $id], $data);

        $mail_to_name = env('MAIL_SOLPAGAMENTO_TO_NAME');
        $mail_to_address = env('MAIL_SOLPAGAMENTO_TO_ADDRESS');
        $mail_subject = env('MAIL_SOLPAGAMENTO_SUBJECT');
        $mail_attachment = $destinationPath . DIRECTORY_SEPARATOR . $fileName;

        Mail::send('mail-solpagamento', $data, function($message) use ($mail_to_name, $mail_to_address, $mail_subject, $mail_attachment) {
            $message->to($mail_to_address, $mail_to_name);
            $message->subject($mail_subject);
            $message->attach($mail_attachment);
        });

        return $data;
    });

    // cria uma solicitação de protesto
    $router->post('/solprotesto', function (Request $request) {
        $fields = $request->only([
            'CNPJ',
            'RAZAO_SOCIAL',
            'NOTA_FISCAL',
            'NOTA_FISCAL_SERIE',
            'PARCELA',
            'DATA_VENCIMENTO_ORIGINAL',
            'VALOR',
            'CONTATO',
            'TELEFONE',
            'EMAIL',
            'JUSTIFICATIVA',
            'FILE_AVISO_CARTORIO',
            'ID_MOTIVO_SOL_PROTESTO'
        ]);

        $this->validate($request, [
            'CNPJ' => 'required',
            'RAZAO_SOCIAL' => 'required',
            'NOTA_FISCAL' => 'required',
            'DATA_VENCIMENTO_ORIGINAL' => 'required|date_format:d/m/Y|before:-5 days',
            'VALOR' => 'required',
            'CONTATO' => 'required',
            'TELEFONE' => 'required',
            'EMAIL' => 'required|email',
            'JUSTIFICATIVA' => 'required',
            'FILE_AVISO_CARTORIO' => 'required',
            'ID_MOTIVO_SOL_PROTESTO' => 'required'
        ]);

        $file = $request->file('FILE_AVISO_CARTORIO');
        $fileName = uniqid() . '_' . $file->getClientOriginalName();
        $destinationPath = 'uploads' . DIRECTORY_SEPARATOR . 'AVISO_CARTORIO';
        $file->move($destinationPath, $fileName);

        $data = array_merge($fields, [
            'FILE_AVISO_CARTORIO' => $fileName,
            'ID_STATUS_SOLICITACAO' => 1,
            'CREATED_AT' => \Carbon\Carbon::now(new DateTimeZone('America/Sao_Paulo')),
            'UPDATED_AT' => \Carbon\Carbon::now(new DateTimeZone('America/Sao_Paulo'))
        ]);

        $id = DB::table('SOL_PROTESTO')->insertGetId($data);

        $data = array_merge(['ID_SOL_PROTESTO' => $id], $data);

        $mail_to_name = env('MAIL_SOLPROTESTO_TO_NAME');
        $mail_to_address = env('MAIL_SOLPROTESTO_TO_ADDRESS');
        $mail_subject = env('MAIL_SOLPROTESTO_SUBJECT');
        $mail_attachment = $destinationPath . DIRECTORY_SEPARATOR . $fileName;

        Mail::send('mail-solprotesto', $data, function($message) use ($mail_to_name, $mail_to_address, $mail_subject, $mail_attachment) {
            $message->to($mail_to_address, $mail_to_name);
            $message->subject($mail_subject);
            $message->attach($mail_attachment);
        });

        return $data;
    });

    // cria um representante comercial (RCA)
    $router->post('/rca', function (Request $request) {
        $fields = $request->only([
            'EMPRESA',
            'ENDERECO',
            'CIDADE',
            'ESTADO',
            'TELEFONE_CELULAR',
            'TELEFONE_FIXO',
            'RESPONSAVEL_COMERCIAL',
            'MARCAS_REPRESENTADAS',
            'REGIAO_ATUACAO',
            'FILE_CURRICULUM_APRESENTACAO'
        ]);

        $this->validate($request, [
            'EMPRESA' => 'required',
            'ENDERECO' => 'required',
            'CIDADE' => 'required',
            'ESTADO' => 'required',
            'TELEFONE_CELULAR' => 'required',
            'RESPONSAVEL_COMERCIAL' => 'required',
            'MARCAS_REPRESENTADAS' => 'required',
            'REGIAO_ATUACAO' => 'required'
        ]);

        $data = array_merge($fields, [
            'ID_STATUS_RCA' => 1,
            'CREATED_AT' => \Carbon\Carbon::now(new DateTimeZone('America/Sao_Paulo')),
            'UPDATED_AT' => \Carbon\Carbon::now(new DateTimeZone('America/Sao_Paulo'))
        ]);

        $fileName = '';
        $destinationPath = '';

        if ($request->hasFile('FILE_CURRICULUM_APRESENTACAO')) {
            $file = $request->file('FILE_CURRICULUM_APRESENTACAO');
            $fileName = uniqid() . '_' . $file->getClientOriginalName();
            $destinationPath = 'uploads' . DIRECTORY_SEPARATOR . 'CURRICULUM_APRESENTACAO';
            $file->move($destinationPath, $fileName);

            $data = array_merge($data, [
                'FILE_CURRICULUM_APRESENTACAO' => $fileName
            ]);
        }

        $id = DB::table('RCA')->insertGetId($data);

        $data = array_merge(['ID_RCA' => $id], $data);

        $mail_to_name = env('MAIL_RCA_TO_NAME');
        $mail_to_address = env('MAIL_RCA_TO_ADDRESS');
        $mail_subject = env('MAIL_RCA_SUBJECT') . ' - ' . $data['ESTADO'];
        $mail_attachment = $destinationPath . DIRECTORY_SEPARATOR . $fileName;

        Mail::send('mail-rca', $data, function($message) use ($mail_to_name, $mail_to_address, $mail_subject, $mail_attachment) {
            $message->to($mail_to_address, $mail_to_name);
            $message->subject($mail_subject);
            $message->attach($mail_attachment);
        });

        return $data;
    });
});

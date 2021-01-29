<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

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
            'DATA_VENCIMENTO_ORIGINAL' => 'required|date_format:d/m/Y',
            'CONTATO' => 'required',
            'TELEFONE' => 'required',
            'EMAIL' => 'required|email',
            'JUSTIFICATIVA' => 'required',
            'ID_MOTIVO_SOL_PRORROGACAO' => 'required'
        ]);

        if (Carbon::createFromFormat('d/m/Y', $fields['DATA_VENCIMENTO_ORIGINAL']) <= Carbon::today()) {
            return response()->json(["DATA_VENCIMENTO_ORIGINAL" => ["O campo DATA_VENCIMENTO_ORIGINAL deve ser uma data posterior a hoje."]], 422);
        }

        // verifica se já há um registro com o mesmo CNPJ e NOTA_FISCAL no dia atual
        $solProrrogacao = DB::table('SOL_PRORROGACAO')
                                ->where('CNPJ', $fields['CNPJ'])
                                ->where('NOTA_FISCAL', $fields['NOTA_FISCAL'])
                                ->whereDate('CREATED_AT', Carbon::today())
                                ->first();

        if ($solProrrogacao) {
            return response()->json([
                'message' => 'A solicitação referente à NF ' . $fields['NOTA_FISCAL'] . ' já foi registrada no dia de hoje. Por favor, aguarde nosso retorno.'
            ], 412);
        }

        $data = array_merge($fields, [
            'ID_STATUS_SOLICITACAO' => 1,
            'CREATED_AT' => Carbon::now()->toISOString(),
            'UPDATED_AT' => Carbon::now()->toISOString()
        ]);

        $id = DB::table('SOL_PRORROGACAO')->insertGetId($data);

        $data = array_merge(['ID_SOL_PRORROGACAO' => $id], $data);

        sendMailToUser('mail-solprorrogacao', $data);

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

        // verifica se já há um registro com o mesmo CNPJ e NOTA_FISCAL no dia atual
        $solPagamento = DB::table('SOL_PAGAMENTO')
                                ->where('CNPJ', $fields['CNPJ'])
                                ->where('NOTA_FISCAL', $fields['NOTA_FISCAL'])
                                ->whereDate('CREATED_AT', Carbon::today())
                                ->first();

        if ($solPagamento) {
            return response()->json([
                'message' => 'A solicitação referente à NF ' . $fields['NOTA_FISCAL'] . ' já foi registrada no dia de hoje. Por favor, aguarde nosso retorno.'
            ], 412);
        }

        $file = $request->file('FILE_NFD');
        $fileName = uniqid() . '_' . $file->getClientOriginalName();
        $destinationPath = 'uploads' . DIRECTORY_SEPARATOR . 'NFD';
        $file->move($destinationPath, $fileName);

        $data = array_merge($fields, [
            'FILE_NFD' => $fileName,
            'ID_STATUS_SOLICITACAO' => 1,
            'CREATED_AT' => Carbon::now()->toISOString(),
            'UPDATED_AT' => Carbon::now()->toISOString()
        ]);

        $id = DB::table('SOL_PAGAMENTO')->insertGetId($data);

        $data = array_merge(['ID_SOL_PAGAMENTO' => $id], $data);

        $mail_attachment = $destinationPath . DIRECTORY_SEPARATOR . $fileName;

        sendMailToUser('mail-solpagamento', $data, $mail_attachment);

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
            'DATA_VENCIMENTO_ORIGINAL' => 'required|date_format:d/m/Y',
            'VALOR' => 'required',
            'CONTATO' => 'required',
            'TELEFONE' => 'required',
            'EMAIL' => 'required|email',
            'JUSTIFICATIVA' => 'required',
            'FILE_AVISO_CARTORIO' => 'required',
            'ID_MOTIVO_SOL_PROTESTO' => 'required'
        ]);

        if (Carbon::createFromFormat('d/m/Y', $fields['DATA_VENCIMENTO_ORIGINAL']) > Carbon::today()->subDays(5)) {
            return response()->json(["DATA_VENCIMENTO_ORIGINAL" => ["O campo DATA_VENCIMENTO_ORIGINAL deve ser ao menos 5 dias anterior ao dia atual."]], 422);
        }

        // verifica se já há um registro com o mesmo CNPJ e NOTA_FISCAL no dia atual
        $solProtesto = DB::table('SOL_PROTESTO')
                                ->where('CNPJ', $fields['CNPJ'])
                                ->where('NOTA_FISCAL', $fields['NOTA_FISCAL'])
                                ->whereDate('CREATED_AT', Carbon::today())
                                ->first();

        if ($solProtesto) {
            return response()->json([
                'message' => 'A solicitação referente à NF ' . $fields['NOTA_FISCAL'] . ' já foi registrada no dia de hoje. Por favor, aguarde nosso retorno.'
            ], 412);
        }

        $file = $request->file('FILE_AVISO_CARTORIO');
        $fileName = uniqid() . '_' . $file->getClientOriginalName();
        $destinationPath = 'uploads' . DIRECTORY_SEPARATOR . 'AVISO_CARTORIO';
        $file->move($destinationPath, $fileName);

        $data = array_merge($fields, [
            'FILE_AVISO_CARTORIO' => $fileName,
            'ID_STATUS_SOLICITACAO' => 1,
            'CREATED_AT' => Carbon::now()->toISOString(),
            'UPDATED_AT' => Carbon::now()->toISOString()
        ]);

        $id = DB::table('SOL_PROTESTO')->insertGetId($data);

        $data = array_merge(['ID_SOL_PROTESTO' => $id], $data);

        $mail_attachment = $destinationPath . DIRECTORY_SEPARATOR . $fileName;

        sendMailToUser('mail-solprotesto', $data, $mail_attachment);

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

        // verifica se já há um registro com a mesma EMPRESA no dia atual
        $rca = DB::table('RCA')
                        ->where('EMPRESA', $fields['EMPRESA'])
                        ->whereDate('CREATED_AT', Carbon::today())
                        ->first();

        if ($rca) {
            return response()->json([
                'message' => 'O seu cadastro já foi registrado no dia de hoje. Por favor, aguarde nosso retorno.'
            ], 412);
        }

        $data = array_merge($fields, [
            'ID_STATUS_RCA' => 1,
            'CREATED_AT' => Carbon::now()->toISOString(),
            'UPDATED_AT' => Carbon::now()->toISOString()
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

        $mail_attachment = $destinationPath . DIRECTORY_SEPARATOR . $fileName;

        sendMailToUser('mail-rca', $data, $mail_attachment);

        return $data;
    });
});

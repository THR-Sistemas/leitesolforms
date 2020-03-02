<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

$router->group(['prefix' => 'api'], function ($router) {
    // lista os motivos de prorrogação
    $router->get('/solprorrogacao/motivo', function (Request $request) {
        $data = DB::table('ATENDIMENTO.MOTIVO_SOL_PRORROGACAO')->get();

        return $data;
    });

    // lista os motivos de protesto
    $router->get('/solprotesto/motivo', function (Request $request) {
        $data = DB::table('ATENDIMENTO.MOTIVO_SOL_PROTESTO')->get();

        return $data;
    });

    // lista munícipios por UF
    $router->get('/municipio/{uf}', function (Request $request, $uf) {
        $data = DB::table('ATENDIMENTO.MUNICIPIO')->where('UF', $uf)->get();

        return $data;
    });

    // cria uma solicitação de prorrogação
    $router->post('/solprorrogacao', function (Request $request) {
        $fields = $request->only([
            'CNPJ',
            'NOTA_FISCAL',
            'ID_MOTIVO_SOL_PRORROGACAO',
            'CONTATO',
            'TELEFONE',
            'EMAIL',
            'JUSTIFICATIVA'
        ]);

        $this->validate($request, [
            'CNPJ' => 'required',
            'NOTA_FISCAL' => 'required',
            'CONTATO' => 'required',
            'TELEFONE' => 'required',
            'EMAIL' => 'required|email',
            'JUSTIFICATIVA' => 'required',
            'ID_MOTIVO_SOL_PRORROGACAO' => 'required'
        ]);

        $data = array_merge($fields, [
            'CREATED_AT' => \Carbon\Carbon::now(),
            'UPDATED_AT' => \Carbon\Carbon::now()
        ]);

        $id = DB::table('ATENDIMENTO.SOL_PRORROGACAO')->insertGetId($data);

        return array_merge(['ID_SOL_PRORROGACAO' => $id], $data);
    });

    // cria uma solicitação de pagamento
    $router->post('/solpagamento', function (Request $request) {
        $fields = $request->only([
            'NOTA_FISCAL',
            'DATA_EMISSAO',
            'VALOR',
            'CONTATO',
            'TELEFONE',
            'EMAIL',
            'CNPJ',
            'BANCO',
            'AGENCIA',
            'CONTA_CORRENTE',
            'FILE_NFD'
        ]);

        $this->validate($request, [
            'NOTA_FISCAL' => 'required',
            'DATA_EMISSAO' => 'required|date_format:d/m/Y',
            'VALOR' => 'required',
            'CONTATO' => 'required',
            'TELEFONE' => 'required',
            'EMAIL' => 'required|email',
            'CNPJ' => 'required',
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
            'CREATED_AT' => \Carbon\Carbon::now(),
            'UPDATED_AT' => \Carbon\Carbon::now()
        ]);

        $id = DB::table('ATENDIMENTO.SOL_PAGAMENTO')->insertGetId($data);

        return array_merge(['ID_SOL_PAGAMENTO' => $id], $data);
    });

    // cria uma solicitação de protesto
    $router->post('/solprotesto', function (Request $request) {
        $fields = $request->only([
            'CNPJ',
            'RAZAO_SOCIAL',
            'NOTA_FISCAL',
            'DATA_VENCIMENTO',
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
            'DATA_VENCIMENTO' => 'required|date_format:d/m/Y',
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
            'CREATED_AT' => \Carbon\Carbon::now(),
            'UPDATED_AT' => \Carbon\Carbon::now()
        ]);

        $id = DB::table('ATENDIMENTO.SOL_PROTESTO')->insertGetId($data);

        return array_merge(['ID_SOL_PROTESTO' => $id], $data);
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
            'CREATED_AT' => \Carbon\Carbon::now(),
            'UPDATED_AT' => \Carbon\Carbon::now()
        ]);

        if ($request->hasFile('FILE_CURRICULUM_APRESENTACAO')) {
            $file = $request->file('FILE_CURRICULUM_APRESENTACAO');
            $fileName = uniqid() . '_' . $file->getClientOriginalName();
            $destinationPath = 'uploads' . DIRECTORY_SEPARATOR . 'CURRICULUM_APRESENTACAO';
            $file->move($destinationPath, $fileName);

            $data = array_merge($data, [
                'FILE_CURRICULUM_APRESENTACAO' => $fileName
            ]);
        }

        $id = DB::table('ATENDIMENTO.RCA')->insertGetId($data);

        return array_merge(['ID_RCA' => $id], $data);
    });
});

$router->get('{path:.*}', function () {
    return view('app');
});
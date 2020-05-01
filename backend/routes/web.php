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
use Firebase\JWT\JWT;
use Firebase\JWT\ExpiredException;
use Illuminate\Support\Facades\Hash;

// gera um token jwt
function generateToken($userId) {
    $payload = [
        'iss' => 'lumen-jwt',
        'sub' => $userId
    ];

    return JWT::encode($payload, env('JWT_SECRET'));
}

$router->group(['prefix' => 'api/admin'], function ($router) {
    // login
    $router->post('login', function (Request $request) {
        $fields = $request->only([
            'EMAIL',
            'SENHA'
        ]);

        $this->validate($request, [
            'EMAIL' => 'required|email',
            'SENHA' => 'required'
        ]);

        // tenta encontrar o usuário no banco
        $user = DB::table('ATENDIMENTO.USUARIO')->where('EMAIL', $fields['EMAIL'])->first();

        if (!$user) {
            return response()->json(['error' => 'E-mail não cadastrado.'], 400);
        }

        // checa se a senha informada bate com a senha salva no banco, gera o token e retorna o usuário
        if (Hash::check($fields['SENHA'], $user->SENHA)) {
            return response()->json([
                'ID_USUARIO' => $user->ID_USUARIO,
                'NOME' => $user->NOME,
                'EMAIL' => $user->EMAIL,
                'TOKEN' => generateToken($user->ID_USUARIO)
            ], 200);
        }

        return response()->json(['error' => 'Os dados de login são inválidos.'], 400);
    });

    $router->group(['middleware' => 'JWT'], function ($router) {
        // cadastra um usuário
        $router->post('/usuario', function (Request $request) {
            $fields = $request->only([
                'NOME',
                'EMAIL',
                'SENHA'
            ]);

            $this->validate($request, [
                'NOME' => 'required',
                'EMAIL' => 'required|email|unique:USUARIO,EMAIL',
                'SENHA' => 'required'
            ]);

            $data = array_merge($fields, [
                'CREATED_AT' => \Carbon\Carbon::now(),
                'UPDATED_AT' => \Carbon\Carbon::now(),
                'SENHA' => Hash::make($fields['SENHA'])
            ]);

            $id = DB::table('ATENDIMENTO.USUARIO')->insertGetId($data);

            unset($data['SENHA']);

            return array_merge([
                'ID_USUARIO' => $id,
                $data,
                'TOKEN' => generateToken($id)
            ]);
        });

        // lista os usuários cadastrados
        $router->get('/usuario', function (Request $request) {
            $data = DB::table('ATENDIMENTO.USUARIO')->select('ID_USUARIO', 'NOME', 'EMAIL')->paginate(10);

            return $data;
        });

        // lista os status de solicitação
        $router->get('/statussolicitacao', function (Request $request) {
            $data = DB::table('ATENDIMENTO.STATUS_SOLICITACAO')->get();

            return $data;
        });

        // lista os status de RCA
        $router->get('/statusrca', function (Request $request) {
            $data = DB::table('ATENDIMENTO.STATUS_RCA')->get();

            return $data;
        });

        // rotas de solicitação de prorrogação
        $router->group(['prefix' => 'solprorrogacao'], function ($router) {
            // all
            $router->get('/', function (Request $request) {
                $status = $request->has('status') ? $request->get('status') : 0;
                $operator = $status == 0 ? '>' : '=';
                $data = DB::table('ATENDIMENTO.SOL_PRORROGACAO')
                            ->join('ATENDIMENTO.MOTIVO_SOL_PRORROGACAO', 'ATENDIMENTO.SOL_PRORROGACAO.ID_MOTIVO_SOL_PRORROGACAO', '=', 'ATENDIMENTO.MOTIVO_SOL_PRORROGACAO.ID_MOTIVO_SOL_PRORROGACAO')
                            ->join('ATENDIMENTO.STATUS_SOLICITACAO', function ($join) use ($operator, $status) {
                                $join
                                    ->on('ATENDIMENTO.SOL_PRORROGACAO.ID_STATUS_SOLICITACAO', '=', 'ATENDIMENTO.STATUS_SOLICITACAO.ID_STATUS_SOLICITACAO')
                                    ->where('ATENDIMENTO.STATUS_SOLICITACAO.ID_STATUS_SOLICITACAO', $operator, $status);
                                })
                            ->select('ATENDIMENTO.SOL_PRORROGACAO.*', 'ATENDIMENTO.MOTIVO_SOL_PRORROGACAO.NOME as NOME_MOTIVO_SOL_PRORROGACAO', 'ATENDIMENTO.STATUS_SOLICITACAO.NOME as NOME_STATUS_SOLICITACAO')
                            ->paginate(10);

                return $data;
            });

            // by id
            $router->get('/{id}', function (Request $request, $id) {
                $data = DB::table('ATENDIMENTO.SOL_PRORROGACAO')
                            ->join('ATENDIMENTO.MOTIVO_SOL_PRORROGACAO', 'ATENDIMENTO.SOL_PRORROGACAO.ID_MOTIVO_SOL_PRORROGACAO', '=', 'ATENDIMENTO.MOTIVO_SOL_PRORROGACAO.ID_MOTIVO_SOL_PRORROGACAO')
                            ->select('ATENDIMENTO.SOL_PRORROGACAO.*', 'ATENDIMENTO.MOTIVO_SOL_PRORROGACAO.NOME as NOME_MOTIVO_SOL_PRORROGACAO')
                            ->where('ID_SOL_PRORROGACAO', $id)
                            ->first();

                return response()->json($data);
            });

            // update
            $router->put('/{id}', function (Request $request, $id) {
                $fields = $request->only([
                    'ID_STATUS_SOLICITACAO',
                    'OBSERVACAO'
                ]);

                $this->validate($request, [
                    'ID_STATUS_SOLICITACAO' => 'required',
                ]);

                $data = array_merge($fields, [
                    'UPDATED_AT' => \Carbon\Carbon::now()
                ]);

                DB::table('ATENDIMENTO.SOL_PRORROGACAO')
                    ->where('ID_SOL_PRORROGACAO', $id)
                    ->update($data);

                return $data;
            });
        });

        // rotas de solicitação de pagamento
        $router->group(['prefix' => 'solpagamento'], function ($router) {
            // all
            $router->get('/', function (Request $request) {
                $status = $request->has('status') ? $request->get('status') : 0;
                $operator = $status == 0 ? '>' : '=';
                $data = DB::table('ATENDIMENTO.SOL_PAGAMENTO')
                            ->join('ATENDIMENTO.STATUS_SOLICITACAO', function ($join) use ($operator, $status) {
                                $join
                                    ->on('ATENDIMENTO.SOL_PAGAMENTO.ID_STATUS_SOLICITACAO', '=', 'ATENDIMENTO.STATUS_SOLICITACAO.ID_STATUS_SOLICITACAO')
                                    ->where('ATENDIMENTO.STATUS_SOLICITACAO.ID_STATUS_SOLICITACAO', $operator, $status);
                                })
                                ->select('ATENDIMENTO.SOL_PAGAMENTO.*', 'ATENDIMENTO.STATUS_SOLICITACAO.NOME as NOME_STATUS_SOLICITACAO')
                                ->paginate(10);

                return $data;
            });

            // by id
            $router->get('/{id}', function (Request $request, $id) {
                $data = DB::table('ATENDIMENTO.SOL_PAGAMENTO')->where('ID_SOL_PAGAMENTO', $id)->first();

                return response()->json($data);
            });

            // update
            $router->put('/{id}', function (Request $request, $id) {
                $fields = $request->only([
                    'ID_STATUS_SOLICITACAO',
                    'OBSERVACAO'
                ]);

                $this->validate($request, [
                    'ID_STATUS_SOLICITACAO' => 'required',
                ]);

                $data = array_merge($fields, [
                    'UPDATED_AT' => \Carbon\Carbon::now()
                ]);

                DB::table('ATENDIMENTO.SOL_PAGAMENTO')
                    ->where('ID_SOL_PAGAMENTO', $id)
                    ->update($data);

                return $data;
            });
        });

        // rotas de solicitação de protesto
        $router->group(['prefix' => 'solprotesto'], function ($router) {
            // all
            $router->get('/', function (Request $request) {
                $status = $request->has('status') ? $request->get('status') : 0;
                $operator = $status == 0 ? '>' : '=';
                $data = DB::table('ATENDIMENTO.SOL_PROTESTO')
                            ->join('ATENDIMENTO.MOTIVO_SOL_PROTESTO', 'ATENDIMENTO.SOL_PROTESTO.ID_MOTIVO_SOL_PROTESTO', '=', 'ATENDIMENTO.MOTIVO_SOL_PROTESTO.ID_MOTIVO_SOL_PROTESTO')
                            ->join('ATENDIMENTO.STATUS_SOLICITACAO', function ($join) use ($operator, $status) {
                                $join
                                    ->on('ATENDIMENTO.SOL_PROTESTO.ID_STATUS_SOLICITACAO', '=', 'ATENDIMENTO.STATUS_SOLICITACAO.ID_STATUS_SOLICITACAO')
                                    ->where('ATENDIMENTO.STATUS_SOLICITACAO.ID_STATUS_SOLICITACAO', $operator, $status);
                                })
                            ->select('ATENDIMENTO.SOL_PROTESTO.*', 'ATENDIMENTO.MOTIVO_SOL_PROTESTO.NOME as NOME_MOTIVO_SOL_PROTESTO', 'ATENDIMENTO.STATUS_SOLICITACAO.NOME as NOME_STATUS_SOLICITACAO')
                            ->paginate(10);

                return $data;
            });

            // by id
            $router->get('/{id}', function (Request $request, $id) {
                $data = DB::table('ATENDIMENTO.SOL_PROTESTO')
                            ->join('ATENDIMENTO.MOTIVO_SOL_PROTESTO', 'ATENDIMENTO.SOL_PROTESTO.ID_MOTIVO_SOL_PROTESTO', '=', 'ATENDIMENTO.MOTIVO_SOL_PROTESTO.ID_MOTIVO_SOL_PROTESTO')
                            ->select('ATENDIMENTO.SOL_PROTESTO.*', 'ATENDIMENTO.MOTIVO_SOL_PROTESTO.NOME as NOME_MOTIVO_SOL_PROTESTO')
                            ->where('ID_SOL_PROTESTO', $id)
                            ->first();

                return response()->json($data);
            });

            // update
            $router->put('/{id}', function (Request $request, $id) {
                $fields = $request->only([
                    'ID_STATUS_SOLICITACAO',
                    'OBSERVACAO'
                ]);

                $this->validate($request, [
                    'ID_STATUS_SOLICITACAO' => 'required',
                ]);

                $data = array_merge($fields, [
                    'UPDATED_AT' => \Carbon\Carbon::now()
                ]);

                DB::table('ATENDIMENTO.SOL_PROTESTO')
                    ->where('ID_SOL_PROTESTO', $id)
                    ->update($data);

                return $data;
            });
        });

        // rotas de rca
        $router->group(['prefix' => 'rca'], function ($router) {
            // all
            $router->get('/', function (Request $request) {
                $status = $request->has('status') ? $request->get('status') : 0;
                $operator = $status == 0 ? '>' : '=';
                $data = DB::table('ATENDIMENTO.RCA')
                            ->join('ATENDIMENTO.STATUS_RCA', function ($join) use ($operator, $status) {
                                $join
                                    ->on('ATENDIMENTO.RCA.ID_STATUS_RCA', '=', 'ATENDIMENTO.STATUS_RCA.ID_STATUS_RCA')
                                    ->where('ATENDIMENTO.STATUS_RCA.ID_STATUS_RCA', $operator, $status);
                                })
                            ->select('ATENDIMENTO.RCA.*', 'ATENDIMENTO.STATUS_RCA.NOME as NOME_STATUS_RCA')
                            ->paginate(10);

                return $data;
            });

             // by id
            $router->get('/{id}', function (Request $request, $id) {
                $data = DB::table('ATENDIMENTO.RCA')
                            ->select('ATENDIMENTO.RCA.*')
                            ->where('ID_RCA', $id)
                            ->first();

                return response()->json($data);
            });

            // update
            $router->put('/{id}', function (Request $request, $id) {
                $fields = $request->only([
                    'ID_STATUS_RCA',
                    'OBSERVACAO'
                ]);

                $this->validate($request, [
                    'ID_STATUS_RCA' => 'required',
                ]);

                $data = array_merge($fields, [
                    'UPDATED_AT' => \Carbon\Carbon::now()
                ]);

                DB::table('ATENDIMENTO.RCA')
                    ->where('ID_RCA', $id)
                    ->update($data);

                return $data;
            });
        });
    });
});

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
            'DATA_VENCIMENTO_ORIGINAL',
            'ID_MOTIVO_SOL_PRORROGACAO',
            'CONTATO',
            'TELEFONE',
            'EMAIL',
            'JUSTIFICATIVA'
        ]);

        $this->validate($request, [
            'CNPJ' => 'required',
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
            'ID_STATUS_SOLICITACAO' => 1,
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
            'ID_STATUS_RCA' => 1,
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

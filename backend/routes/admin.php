<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Firebase\JWT\JWT;
use Firebase\JWT\ExpiredException;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

// gera um token jwt
function generateToken($userId) {
    $payload = [
        'iss' => 'lumen-jwt',
        'sub' => $userId
    ];

    return JWT::encode($payload, env('JWT_SECRET'));
}

// rotas internas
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
        $user = DB::table('USUARIO')->where('EMAIL', $fields['EMAIL'])->first();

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
                'CREATED_AT' => Carbon::now('America/Sao_Paulo'),
                'UPDATED_AT' => Carbon::now('America/Sao_Paulo'),
                'SENHA' => Hash::make($fields['SENHA'])
            ]);

            $id = DB::table('USUARIO')->insertGetId($data);

            unset($data['SENHA']);

            return array_merge([
                'ID_USUARIO' => $id,
                $data,
                'TOKEN' => generateToken($id)
            ]);
        });

        // lista os usuários cadastrados
        $router->get('/usuario', function (Request $request) {
            $data = DB::table('USUARIO')->select('ID_USUARIO', 'NOME', 'EMAIL')->paginate(10);

            return $data;
        });

        // lista os status de solicitação
        $router->get('/statussolicitacao', function (Request $request) {
            $data = DB::table('STATUS_SOLICITACAO')->get();

            return $data;
        });

        // lista os status de RCA
        $router->get('/statusrca', function (Request $request) {
            $data = DB::table('STATUS_RCA')->get();

            return $data;
        });

        // download de arquivos
        $router->get('/files', function (Request $request) {
            $folder = $request->get('folder');
            $filename = $request->get('filename');
            $filepath = 'uploads' . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . $filename;
            $headers = [
                'Content-Type' => 'application/octet-stream',
                'Content-Disposition' => 'attachment; filename='. $filename,
            ];

            return response()->download($filepath, $filename, $headers);
        });

        // rotas de solicitação de prorrogação
        $router->group(['prefix' => 'solprorrogacao'], function ($router) {
            // all
            $router->get('/', function (Request $request) {
                $status = $request->has('status') ? $request->get('status') : 0;
                $operator = $status == 0 ? '>' : '=';
                $data = DB::table('SOL_PRORROGACAO')
                            ->join('MOTIVO_SOL_PRORROGACAO', 'SOL_PRORROGACAO.ID_MOTIVO_SOL_PRORROGACAO', '=', 'MOTIVO_SOL_PRORROGACAO.ID_MOTIVO_SOL_PRORROGACAO')
                            ->join('STATUS_SOLICITACAO', function ($join) use ($operator, $status) {
                                $join
                                    ->on('SOL_PRORROGACAO.ID_STATUS_SOLICITACAO', '=', 'STATUS_SOLICITACAO.ID_STATUS_SOLICITACAO')
                                    ->where('STATUS_SOLICITACAO.ID_STATUS_SOLICITACAO', $operator, $status);
                                })
                            ->select('SOL_PRORROGACAO.*', 'MOTIVO_SOL_PRORROGACAO.NOME as NOME_MOTIVO_SOL_PRORROGACAO', 'STATUS_SOLICITACAO.NOME as NOME_STATUS_SOLICITACAO')
                            ->paginate(10);

                return $data;
            });

            // by id
            $router->get('/{id}', function (Request $request, $id) {
                $data = DB::table('SOL_PRORROGACAO')
                            ->join('MOTIVO_SOL_PRORROGACAO', 'SOL_PRORROGACAO.ID_MOTIVO_SOL_PRORROGACAO', '=', 'MOTIVO_SOL_PRORROGACAO.ID_MOTIVO_SOL_PRORROGACAO')
                            ->select('SOL_PRORROGACAO.*', 'MOTIVO_SOL_PRORROGACAO.NOME as NOME_MOTIVO_SOL_PRORROGACAO')
                            ->where('ID_SOL_PRORROGACAO', $id)
                            ->first();

                if (!$data) {
                    return response()->json(['message' => 'Informação não encontrada.'], 404);
                }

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
                    'UPDATED_AT' => Carbon::now('America/Sao_Paulo')
                ]);

                DB::table('SOL_PRORROGACAO')
                    ->where('ID_SOL_PRORROGACAO', $id)
                    ->update($data);

                return $data;
            });

            // send email
            $router->post('/{id}/sendmail', function (Request $request, $id) {
                $data = DB::table('SOL_PRORROGACAO')->where('ID_SOL_PRORROGACAO', $id)->first();
                $data = json_decode(json_encode($data), true);

                sendMailToUser('mail-solprorrogacao', $data);

                return response(204);
            });
        });

        // rotas de solicitação de pagamento
        $router->group(['prefix' => 'solpagamento'], function ($router) {
            // all
            $router->get('/', function (Request $request) {
                $status = $request->has('status') ? $request->get('status') : 0;
                $operator = $status == 0 ? '>' : '=';
                $data = DB::table('SOL_PAGAMENTO')
                            ->join('STATUS_SOLICITACAO', function ($join) use ($operator, $status) {
                                $join
                                    ->on('SOL_PAGAMENTO.ID_STATUS_SOLICITACAO', '=', 'STATUS_SOLICITACAO.ID_STATUS_SOLICITACAO')
                                    ->where('STATUS_SOLICITACAO.ID_STATUS_SOLICITACAO', $operator, $status);
                                })
                                ->select('SOL_PAGAMENTO.*', 'STATUS_SOLICITACAO.NOME as NOME_STATUS_SOLICITACAO')
                                ->paginate(10);

                return $data;
            });

            // by id
            $router->get('/{id}', function (Request $request, $id) {
                $data = DB::table('SOL_PAGAMENTO')->where('ID_SOL_PAGAMENTO', $id)->first();

                if (!$data) {
                    return response()->json(['message' => 'Informação não encontrada.'], 404);
                }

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
                    'UPDATED_AT' => Carbon::now('America/Sao_Paulo')
                ]);

                DB::table('SOL_PAGAMENTO')
                    ->where('ID_SOL_PAGAMENTO', $id)
                    ->update($data);

                return $data;
            });

            // send email
            $router->post('/{id}/sendmail', function (Request $request, $id) {
                $data = DB::table('SOL_PAGAMENTO')->where('ID_SOL_PAGAMENTO', $id)->first();
                $data = json_decode(json_encode($data), true);

                $destinationPath = 'uploads' . DIRECTORY_SEPARATOR . 'NFD';
                $mail_attachment = $destinationPath . DIRECTORY_SEPARATOR . $data['FILE_NFD'];

                sendMailToUser('mail-solpagamento', $data, $mail_attachment);

                return response(204);
            });
        });

        // rotas de solicitação de protesto
        $router->group(['prefix' => 'solprotesto'], function ($router) {
            // all
            $router->get('/', function (Request $request) {
                $status = $request->has('status') ? $request->get('status') : 0;
                $operator = $status == 0 ? '>' : '=';
                $data = DB::table('SOL_PROTESTO')
                            ->join('MOTIVO_SOL_PROTESTO', 'SOL_PROTESTO.ID_MOTIVO_SOL_PROTESTO', '=', 'MOTIVO_SOL_PROTESTO.ID_MOTIVO_SOL_PROTESTO')
                            ->join('STATUS_SOLICITACAO', function ($join) use ($operator, $status) {
                                $join
                                    ->on('SOL_PROTESTO.ID_STATUS_SOLICITACAO', '=', 'STATUS_SOLICITACAO.ID_STATUS_SOLICITACAO')
                                    ->where('STATUS_SOLICITACAO.ID_STATUS_SOLICITACAO', $operator, $status);
                                })
                            ->select('SOL_PROTESTO.*', 'MOTIVO_SOL_PROTESTO.NOME as NOME_MOTIVO_SOL_PROTESTO', 'STATUS_SOLICITACAO.NOME as NOME_STATUS_SOLICITACAO')
                            ->paginate(10);

                return $data;
            });

            // by id
            $router->get('/{id}', function (Request $request, $id) {
                $data = DB::table('SOL_PROTESTO')
                            ->join('MOTIVO_SOL_PROTESTO', 'SOL_PROTESTO.ID_MOTIVO_SOL_PROTESTO', '=', 'MOTIVO_SOL_PROTESTO.ID_MOTIVO_SOL_PROTESTO')
                            ->select('SOL_PROTESTO.*', 'MOTIVO_SOL_PROTESTO.NOME as NOME_MOTIVO_SOL_PROTESTO')
                            ->where('ID_SOL_PROTESTO', $id)
                            ->first();

                if (!$data) {
                    return response()->json(['message' => 'Informação não encontrada.'], 404);
                }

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
                    'UPDATED_AT' => Carbon::now('America/Sao_Paulo')
                ]);

                DB::table('SOL_PROTESTO')
                    ->where('ID_SOL_PROTESTO', $id)
                    ->update($data);

                return $data;
            });

            // send email
            $router->post('/{id}/sendmail', function (Request $request, $id) {
                $data = DB::table('SOL_PROTESTO')->where('ID_SOL_PROTESTO', $id)->first();
                $data = json_decode(json_encode($data), true);

                $destinationPath = 'uploads' . DIRECTORY_SEPARATOR . 'AVISO_CARTORIO';
                $mail_attachment = $destinationPath . DIRECTORY_SEPARATOR . $data['FILE_AVISO_CARTORIO'];

                sendMailToUser('mail-solprotesto', $data, $mail_attachment);

                return response(204);
            });
        });

        // rotas de rca
        $router->group(['prefix' => 'rca'], function ($router) {
            // all
            $router->get('/', function (Request $request) {
                $status = $request->has('status') ? $request->get('status') : 0;
                $operator = $status == 0 ? '>' : '=';
                $data = DB::table('RCA')
                            ->join('STATUS_RCA', function ($join) use ($operator, $status) {
                                $join
                                    ->on('RCA.ID_STATUS_RCA', '=', 'STATUS_RCA.ID_STATUS_RCA')
                                    ->where('STATUS_RCA.ID_STATUS_RCA', $operator, $status);
                                })
                            ->select('RCA.*', 'STATUS_RCA.NOME as NOME_STATUS_RCA')
                            ->paginate(10);

                return $data;
            });

             // by id
            $router->get('/{id}', function (Request $request, $id) {
                $data = DB::table('RCA')
                            ->select('RCA.*')
                            ->where('ID_RCA', $id)
                            ->first();

                if (!$data) {
                    return response()->json(['message' => 'Informação não encontrada.'], 404);
                }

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
                    'UPDATED_AT' => Carbon::now('America/Sao_Paulo')
                ]);

                DB::table('RCA')
                    ->where('ID_RCA', $id)
                    ->update($data);

                return $data;
            });

            // send email
            $router->post('/{id}/sendmail', function (Request $request, $id) {
                $data = DB::table('RCA')->where('ID_RCA', $id)->first();
                $data = json_decode(json_encode($data), true);

                $destinationPath = 'uploads' . DIRECTORY_SEPARATOR . 'CURRICULUM_APRESENTACAO';
                $mail_attachment = $destinationPath . DIRECTORY_SEPARATOR . $data['FILE_CURRICULUM_APRESENTACAO'];

                sendMailToUser('mail-rca', $data, $mail_attachment);

                return response(204);
            });
        });
    });
});

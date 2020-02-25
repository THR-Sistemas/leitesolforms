<?php
// use \Psr\Http\Message\ServerRequestInterface as Request;
// use \Psr\Http\Message\ResponseInterface as Response;

require './vendor/autoload.php';
// require './db.php';

$config['displayErrorDetails'] = true;

// development
$config['db']['host'] = 'localhost\SQLEXPRESS';
$config['db']['db'] = 'leitesol21_ATENDIMENTO';

// production
// $config['db']['host'] = 'leitesol21_ATENDIMENTO.sqlserver.dbaas.com.br';
// $config['db']['db'] = 'leitesol21_ATENDIMENTO';
// $config['db']['user'] = 'leitesol21_ATENDIMENTO';
// $config['db']['password'] = 'Ls@cht56';

$app = new \Slim\App(['settings' => $config]);

$container = $app->getContainer();

$container['db'] = function ($c) {
    try {
        $db = $c['settings']['db'];

        if ($db['user'] && $db['password']) {
            $pdo = new PDO('sqlsrv:Server=' . $db['host'] . ';Database=' . $db['db'], $db['user'], $db['password']);
        } else {
            $pdo = new PDO('sqlsrv:Server=' . $db['host'] . ';Database=' . $db['db']);
        }

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $pdo;
    } catch (PDOException $e) {
        echo 'Erro de Conexão ' . $e->getMessage() . '\n';
        exit;
    }
};

// $app->get('/hello/{name}', function ($req, $res, array $args) {
//     $name = $args['name'];

//     $query = $this->db->query('SELECT * FROM dbo.PRORROGACAO');
//     $users = [];

//     while ($row = $query->fetch()) {
//         $users[] = [
//             'id' => $row['ID_PRORROGACAO'],
//             'cnpj' => $row['CNPJ']
//         ];
//     }

//     return $res->withJson($users);
// });

// lista os motivos de solicitação de prorrogação
$app->get('/solprorrogacao/motivo', function ($request, $response) {
    $query = $this->db->query('SELECT * FROM dbo.MOTIVO_SOL_PRORROGACAO');
    $data = [];

    while ($row = $query->fetch()) {
        $data[] = [
            'id' => $row['ID_MOTIVO_SOL_PRORROGACAO'],
            'nome' => $row['NOME']
        ];
    }

    return $response->withJson($data);
});

// salva uma solicitação de prorrogação
$app->post('/solprorrogacao', function ($request, $response) {
    $params = $request->getParsedBody();

    $data = [
        cnpj => $params['cnpj'],
        notaFiscal => $params['notaFiscal'],
        motivoSolicitacao => $params['motivoSolicitacao'],
        contato => $params['contato'],
        telefone => $params['telefone'],
        email => $params['email'],
        justificativa => $params['justificativa']
    ];

    try {
        $row = $this->db
            ->prepare('INSERT INTO dbo.SOL_PRORROGACAO (CNPJ, NOTA_FISCAL, ID_MOTIVO_SOL_PRORROGACAO, CONTATO, TELEFONE, EMAIL, JUSTIFICATIVA) VALUES (:cnpj, :notaFiscal, :motivoSolicitacao, :contato, :telefone, :email, :justificativa)')
            ->execute($data);

        return $response->withJson([array_merge([id => $this->db->lastInsertId()], $data)]);
    } catch (PDOException $e) {
        return $response->withJson(["message" => $e->getMessage()], 400);
    }
});

// salva uma solicitação de pagamento
$app->post('/solpagamento', function ($request, $response) {
    $params = $request->getParsedBody();

    $data = [
        notaFiscal => $params['notaFiscal'],
        dataEmissao => $params['dataEmissao'],
        valor => $params['valor'],
        contato => $params['contato'],
        telefone => $params['telefone'],
        email => $params['email'],
        cnpj => $params['cnpj'],
        banco => $params['banco'],
        agencia => $params['agencia'],
        contaCorrente => $params['contaCorrente']
    ];

    try {
        $this->db
            ->prepare('INSERT INTO dbo.SOL_PAGAMENTO (NOTA_FISCAL, DATA_EMISSAO, VALOR, CONTATO, TELEFONE, EMAIL, CNPJ, BANCO, AGENCIA, CONTA_CORRENTE) VALUES (:notaFiscal, :dataEmissao, :valor, :contato, :telefone, :email, :cnpj, :banco, :agencia, :contaCorrente)')
            ->execute($data);

        return $response->withJson([array_merge([id => $this->db->lastInsertId()], $data)]);
    } catch (PDOException $e) {
        return $response->withJson(["message" => $e->getMessage()], 400);
    }
});

$app->run();
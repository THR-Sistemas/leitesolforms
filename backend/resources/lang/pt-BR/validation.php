<?php


return [
    'values' => [
        'DATA_VENCIMENTO_ORIGINAL' => [
            'today' => 'hoje',
            '-5 days' => '5 dias'
        ]
    ],

    'attributes' => array(
        'DATA_VENCIMENTO_ORIGINAL' => 'DATA_VENCIMENTO_ORIGINAL',
        'CNPJ' => 'CNPJ',
        'NOTA_FISCAL' => 'NOTA_FISCAL',
        'ID_MOTIVO_SOL_PRORROGACAO' => 'ID_MOTIVO_SOL_PRORROGACAO',
        'CONTATO' => 'CONTATO',
        'TELEFONE' => 'TELEFONE',
        'EMAIL' => 'EMAIL',
        'JUSTIFICATIVA' => 'JUSTIFICATIVA',
        'ID_MOTIVO_SOL_PRORROGACAO' => 'ID_MOTIVO_SOL_PRORROGACAO',
        'DATA_EMISSAO' => 'DATA_EMISSAO',
        'VALOR' => 'VALOR',
        'BANCO' => 'BANCO',
        'AGENCIA' => 'AGENCIA',
        'CONTA_CORRENTE' => 'CONTA_CORRENTE',
        'FILE_NFD' => 'FILE_NFD',
        'RAZAO_SOCIAL' => 'RAZAO_SOCIAL',
        'FILE_AVISO_CARTORIO' => 'FILE_AVISO_CARTORIO',
        'ID_MOTIVO_SOL_PROTESTO' => 'ID_MOTIVO_SOL_PROTESTO',
        'EMPRESA' => 'EMPRESA',
        'ENDERECO' => 'ENDERECO',
        'CIDADE' => 'CIDADE',
        'ESTADO' => 'ESTADO',
        'TELEFONE_CELULAR' => 'TELEFONE_CELULAR',
        'TELEFONE_FIXO' => 'TELEFONE_FIXO',
        'RESPONSAVEL_COMERCIAL' => 'RESPONSAVEL_COMERCIAL',
        'MARCAS_REPRESENTADAS' => 'MARCAS_REPRESENTADAS',
        'REGIAO_ATUACAO' => 'REGIAO_ATUACAO',
        'FILE_CURRICULUM_APRESENTACAO' => 'FILE_CURRICULUM_APRESENTACAO',
        'SENHA' => 'SENHA'
    ),
    'required'     => 'O campo :attribute é obrigatório.',
    'email'        => 'O campo :attribute precisa ser um endereço válido.',
    'date_format'  => 'O campo :attribute precisa estar no formato dd/mm/aaaa.',
    'before'       => 'O campo :attribute deve ser ao menos :date anterior ao dia atual.',
    'after'        => 'O campo :attribute deve ser uma data posterior a :date.',
    'unique'       => 'Já existe um registro com o campo :attribute informado.'
];
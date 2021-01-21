<h1>Cadastro de RCA</h1>

<table>
    <tbody>
        <tr>
            <td><strong>ID_RCA</strong></td>
            <td>
                {{ $ID_RCA }}
            </td>
        </tr>
        <tr>
            <td><strong>EMPRESA</strong></td>
            <td>
                {{ $EMPRESA }}
            </td>
        </tr>
        <tr>
            <td><strong>ENDERECO</strong></td>
            <td>
                {{ $ENDERECO }}
            </td>
        </tr>
        <tr>
            <td><strong>CIDADE</strong></td>
            <td>
                {{ $CIDADE }}
            </td>
        </tr>
        <tr>
            <td><strong>ESTADO</strong></td>
            <td>
                {{ $ESTADO }}
            </td>
        </tr>
        <tr>
            <td><strong>TELEFONE_CELULAR</strong></td>
            <td>
                {{ $TELEFONE_CELULAR }}
            </td>
        </tr>
        <tr>
            <td><strong>TELEFONE_FIXO</strong></td>
            <td>
                @isset($TELEFONE_FIXO)
                    {{ $TELEFONE_FIXO }}
                @endisset
            </td>
        </tr>
        <tr>
            <td><strong>RESPONSAVEL_COMERCIAL</strong></td>
            <td>
                {{ $RESPONSAVEL_COMERCIAL }}
            </td>
        </tr>
        <tr>
            <td><strong>MARCAS_REPRESENTADAS</strong></td>
            <td>
                {{ $MARCAS_REPRESENTADAS }}
            </td>
        </tr>
        <tr>
            <td><strong>REGIAO_ATUACAO</strong></td>
            <td>
                {{ $REGIAO_ATUACAO }}
            </td>
        </tr>
    </tbody>
</table>

<h1>Solicitação de Pagamento de Devolução</h1>

<table>
    <tbody>
        <tr>
            <td><strong>ID_SOL_PAGAMENTO</strong></td>
            <td>
                {{ $ID_SOL_PAGAMENTO }}
            </td>
        </tr>
        <tr>
            <td><strong>CNPJ</strong></td>
            <td>
                {{ $CNPJ }}
            </td>
        </tr>
        <tr>
            <td><strong>RAZAO_SOCIAL</strong></td>
            <td>
                {{ $RAZAO_SOCIAL }}
            </td>
        </tr>
        <tr>
            <td><strong>NOTA_FISCAL</strong></td>
            <td>
                {{ $NOTA_FISCAL }}
            </td>
        </tr>
        <tr>
            <td><strong>NOTA_FISCAL_SERIE</strong></td>
            <td>
                @isset($NOTA_FISCAL_SERIE)
                    {{ $NOTA_FISCAL_SERIE }}
                @endisset
            </td>
        </tr>
        <tr>
            <td><strong>DATA_EMISSAO</strong></td>
            <td>
                {{ $DATA_EMISSAO }}
            </td>
        </tr>
        <tr>
            <td><strong>VALOR</strong></td>
            <td>
                {{ $VALOR }}
            </td>
        </tr>
        <tr>
            <td><strong>CONTATO</strong></td>
            <td>
                {{ $CONTATO }}
            </td>
        </tr>
        <tr>
            <td><strong>TELEFONE</strong></td>
            <td>
                {{ $TELEFONE }}
            </td>
        </tr>
        <tr>
            <td><strong>EMAIL</strong></td>
            <td>
                {{ $EMAIL }}
            </td>
        </tr>
        <tr>
            <td><strong>BANCO</strong></td>
            <td>
                {{ $BANCO }}
            </td>
        </tr>
        <tr>
            <td><strong>AGENCIA</strong></td>
            <td>
                {{ $AGENCIA }}
            </td>
        </tr>
        <tr>
            <td><strong>CONTA_CORRENTE</strong></td>
            <td>
                {{ $CONTA_CORRENTE }}
            </td>
        </tr>
    </tbody>
</table>

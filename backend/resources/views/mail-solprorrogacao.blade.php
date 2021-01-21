<h1>Solicitação de Prorrogação</h1>

<table>
    <tbody>
        <tr>
            <td>
                <strong>ID_SOL_PRORROGACAO</strong>
            </td>
            <td>
                {{ $ID_SOL_PRORROGACAO }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>CNPJ</strong>
            </td>
            <td>
                {{ $CNPJ }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>RAZAO_SOCIAL</strong>
            </td>
            <td>
                {{ $RAZAO_SOCIAL }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>NOTA_FISCAL</strong>
            </td>
            <td>
                {{ $NOTA_FISCAL }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>NOTA_FISCAL_SERIE</strong>
            </td>
            <td>
                @isset($NOTA_FISCAL_SERIE)
                    {{ $NOTA_FISCAL_SERIE }}
                @endisset
            </td>
        </tr>
        <tr>
            <td>
                <strong>DATA_VENCIMENTO_ORIGINAL</strong>
            </td>
            <td>
                {{ $DATA_VENCIMENTO_ORIGINAL }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>ID_MOTIVO_SOL_PRORROGACAO</strong>
            </td>
            <td>
                {{ $ID_MOTIVO_SOL_PRORROGACAO }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>CONTATO</strong>
            </td>
            <td>
                {{ $CONTATO }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>TELEFONE</strong>
            </td>
            <td>
                {{ $TELEFONE }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>EMAIL</strong>
            </td>
            <td>
                {{ $EMAIL }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>JUSTIFICATIVA</strong>
            </td>
            <td>
                {{ $JUSTIFICATIVA }}
            </td>
        </tr>
    </tbody>
</table>

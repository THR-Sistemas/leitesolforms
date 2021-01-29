<template>
    <v-row>
        <v-col
            sm="12"
            md="8"
            offset-md="2"
        >
            <v-card>
                <v-card-title class="primary--text">
                    Solicitação de Prorrogação
                </v-card-title>
                <v-card-text>
                    <v-form
                        ref="form"
                        @submit.prevent="enviarSolicitacao"
                    >
                        <v-text-field
                            v-model="form.CNPJ"
                            v-mask="'##.###.###/####-##'"
                            outlined
                            label="CNPJ"
                            :rules="[$rules.required, $rules.cnpj]"
                            maxlength="100"
                        />

                        <v-text-field
                            v-model="form.RAZAO_SOCIAL"
                            outlined
                            label="Razão Social"
                            :rules="[$rules.required]"
                            maxlength="100"
                        />

                        <v-row>
                            <v-col
                                class="py-0"
                                cols="12"
                                sm="6"
                            >
                                <v-text-field
                                    v-model="form.NOTA_FISCAL"
                                    outlined
                                    label="Nota Fiscal"
                                    :rules="[$rules.required]"
                                    maxlength="10"
                                />
                            </v-col>
                            <v-col
                                class="py-0"
                                cols="12"
                                sm="6"
                            >
                                <v-text-field
                                    v-model="form.NOTA_FISCAL_SERIE"
                                    outlined
                                    label="Nota Fiscal - Série"
                                    maxlength="10"
                                />
                            </v-col>
                        </v-row>

                        <v-text-field
                            v-model="form.DATA_VENCIMENTO_ORIGINAL"
                            v-mask="'##/##/####'"
                            outlined
                            label="Data de Vencimento Original"
                            :rules="[$rules.required, $rules.brazilDate, $rules.brazilDateFuture(undefined, 'O dia de vencimento deve ser posterior ao dia atual')]"
                            maxlength="10"
                        />

                        <v-select
                            v-model="form.ID_MOTIVO_SOL_PRORROGACAO"
                            outlined
                            label="Motivo da Solicitação"
                            no-data-text="-- carregando opções --"
                            :items="motivosProrrogacao"
                            item-value="ID_MOTIVO_SOL_PRORROGACAO"
                            item-text="NOME"
                            :rules="[$rules.required]"
                        />

                        <v-text-field
                            v-model="form.CONTATO"
                            outlined
                            label="Contato"
                            :rules="[$rules.required]"
                            maxlength="100"
                        />

                        <v-text-field
                            v-model="form.TELEFONE"
                            v-mask="['(##) ####-####', '(##) #####-####']"
                            outlined
                            label="Telefone"
                            :rules="[$rules.required]"
                            maxlength="100"
                        />

                        <v-text-field
                            v-model="form.EMAIL"
                            outlined
                            label="E-mail"
                            type="email"
                            :rules="[$rules.required, $rules.email]"
                            maxlength="100"
                        />

                        <v-textarea
                            v-model="form.JUSTIFICATIVA"
                            outlined
                            label="Justificativa"
                            rows="3"
                            :rules="[$rules.required]"
                            maxlength="500"
                            counter
                        />

                        <v-layout justify-center>
                            <v-btn
                                color="primary"
                                type="submit"
                            >
                                Enviar Solicitação
                            </v-btn>
                        </v-layout>
                    </v-form>
                </v-card-text>
            </v-card>
        </v-col>
    </v-row>
</template>

<script>
    import api from '../../services/api';

    export default {
        data() {
            return {
                form: {
                    CNPJ: null,
                    RAZAO_SOCIAL: null,
                    NOTA_FISCAL: null,
                    NOTA_FISCAL_SERIE: null,
                    DATA_VENCIMENTO_ORIGINAL: null,
                    ID_MOTIVO_SOL_PRORROGACAO: null,
                    CONTATO: null,
                    TELEFONE: null,
                    EMAIL: null,
                    JUSTIFICATIVA: null
                },

                motivosProrrogacao: []
            };
        },

        async created() {
            try {
                const response = await api.getMotivosProrrogacao();

                this.motivosProrrogacao = response.data;
            } catch (error) {}
        },

        methods: {
            async enviarSolicitacao() {
                try {
                    // if (this.$refs.form.validate()) {
                    await api.saveSolProrrogacao(this.form);

                    this.$refs.form.reset();

                    this.$root.$emit('message', { text: 'Sua solicitação foi enviada com sucesso!', color: 'success' });
                    // }
                } catch (error) {
                    let message = 'Erro ao salvar a solicitação.';

                    console.log(error.response.data);
                    console.log(this.form[error.response.data]);

                    if (error.response && error.response.data && error.response.data.message) {
                        message = error.response.data.message;
                    }

                    this.$root.$emit('message', { text: message, color: 'error' });
                }
            }
        }
    };
</script>
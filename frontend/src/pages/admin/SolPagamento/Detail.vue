<template>
	<v-row>
		<v-col
			cols="6"
			offset="3"
		>
			<v-card>
				<v-card-title class="primary--text">
					Solicitação de Pagamento de Devolução
				</v-card-title>
				<v-card-text>
					<v-form
						ref="form"
						@submit.prevent="enviarSolicitacao"
					>
						<v-row>
							<v-col class="pb-0">
								<v-text-field
									:value="form.ID_SOL_PAGAMENTO"
									outlined
									readonly
									label="ID"
								/>
							</v-col>
							<v-col class="pb-0">
								<v-text-field
									:value="new Date(form.CREATED_AT).toLocaleDateString('pt-BR', { hour: 'numeric', minute: 'numeric', second: 'numeric' })"
									outlined
									readonly
									label="Criada em"
								/>
							</v-col>
						</v-row>
						<v-text-field
							:value="form.NOTA_FISCAL"
							outlined
							readonly
							label="Nota fiscal"
						/>
						<v-text-field
							:value="form.DATA_EMISSAO"
							outlined
							readonly
							label="Data de emissão"
						/>
						<v-text-field
							:value="form.CNPJ"
							outlined
							readonly
							label="CNPJ"
						/>
						<v-text-field
							:value="form.VALOR"
							outlined
							readonly
							label="Valor"
							prefix="R$"
						/>
						<v-text-field
							:value="form.CONTATO"
							outlined
							readonly
							label="Contato"
						/>
						<v-text-field
							:value="form.TELEFONE"
							outlined
							readonly
							label="Telefone"
						/>
						<v-text-field
							:value="form.EMAIL"
							outlined
							readonly
							label="E-mail"
						/>
						<v-text-field
							:value="form.BANCO"
							outlined
							readonly
							label="Banco"
						/>
						<v-text-field
							:value="form.AGENCIA"
							outlined
							readonly
							label="Agência"
						/>
						<v-text-field
							:value="form.CONTA_CORRENTE"
							outlined
							readonly
							label="Conta corrente"
						/>
						<v-text-field
							filled
							label="Observação"
							placeholder="digite uma observação para o atendimento"
						/>

						<v-layout justify-space-between>
							<v-btn
								large
								outlined
								color="primary"
								:href="`${$root.config.NFD_UPLOAD_PATH}/${form.FILE_NFD}`"
							>
								<v-icon left>
									mdi-file-download-outline
								</v-icon>
								Baixar anexo
							</v-btn>

							<v-btn
								large
								color="primary"
								type="submit"
							>
								<v-icon left>
									mdi-check
								</v-icon>
								Finalizar Atendimento
							</v-btn>
						</v-layout>
					</v-form>
				</v-card-text>
			</v-card>
		</v-col>
	</v-row>
</template>

<script>
	import api from '../../../services/api';

	export default {
		data() {
			return {
				form: {
					ID_SOL_PAGAMENTO: null,
					CREATED_AT: null,
					NOTA_FISCAL: null,
					DATA_EMISSAO: null,
					VALOR: null,
					CONTATO: null,
					TELEFONE: null,
					EMAIL: null,
					CNPJ: null,
					BANCO: null,
					AGENCIA: null,
					CONTA_CORRENTE: null,
					FILE_NFD: null
				}
			};
		},

		async created() {
			try {
				const response = await api.getSolPagamentoByID(this.$route.params.id);

				this.form = response.data;
			} catch (error) {
				console.log(error);
			}
		},

		methods: {
			// async enviarSolicitacao() {
			// 	try {
			// 		if (this.$refs.form.validate()) {
			// 			await api.saveSolPagamento(this.form);

			// 			this.$refs.form.reset();

			// 			this.$root.$emit('message', { text: 'Sua solicitação foi enviada com sucesso!' });
			// 		}
			// 	} catch (error) {
			// 		// console.log(error);
			// 		this.$root.$emit('message', { text: 'Erro ao salvar a solicitação.', color: 'error' });
			// 	}
			// }
		}
	};
</script>
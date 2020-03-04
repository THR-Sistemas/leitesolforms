<template>
	<v-row>
		<v-col
			cols="6"
			offset="3"
		>
			<v-card>
				<v-card-title class="primary--text">
					Aviso de Protesto
				</v-card-title>
				<v-card-text>
					<v-form
						ref="form"
						@submit.prevent="enviarSolicitacao"
					>
						<v-row>
							<v-col class="pb-0">
								<v-text-field
									:value="form.ID_SOL_PROTESTO"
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
									label="Criado em"
								/>
							</v-col>
						</v-row>
						<v-text-field
							:value="form.CNPJ"
							outlined
							readonly
							label="CNPJ"
						/>
						<v-text-field
							:value="form.RAZAO_SOCIAL"
							outlined
							readonly
							label="Razão social"
						/>
						<v-text-field
							:value="form.NOTA_FISCAL"
							outlined
							readonly
							label="Nota fiscal"
						/>
						<v-text-field
							:value="form.DATA_VENCIMENTO"
							outlined
							readonly
							label="Data de vencimento"
						/>
						<v-text-field
							:value="form.VALOR"
							outlined
							readonly
							label="Valor"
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
							:value="form.NOME_MOTIVO_SOL_PROTESTO"
							outlined
							readonly
							label="Motivo"
						/>
						<v-text-field
							:value="form.JUSTIFICATIVA"
							outlined
							readonly
							label="Justificativa"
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
								:href="`${$root.config.AVISO_CARTORIO_UPLOAD_PATH}/${form.FILE_AVISO_CARTORIO}`"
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
					ID_SOL_PROTESTO: null,
					CREATED_AT: null,
					CNPJ: null,
					RAZAO_SOCIAL: null,
					NOTA_FISCAL: null,
					DATA_VENCIMENTO: null,
					VALOR: null,
					CONTATO: null,
					TELEFONE: null,
					EMAIL: null,
					NOME_MOTIVO_SOL_PROTESTO: null,
					JUSTIFICATIVA: null,
					FILE_AVISO_CARTORIO: null
				}
			};
		},

		async created() {
			try {
				const response = await api.getSolProtestoByID(this.$route.params.id);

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
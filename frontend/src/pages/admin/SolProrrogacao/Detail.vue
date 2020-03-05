<template>
	<v-row>
		<v-col
			cols="6"
			offset="3"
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
						<v-row>
							<v-col class="pb-0">
								<v-text-field
									:value="form.ID_SOL_PRORROGACAO"
									filled
									readonly
									label="ID"
								/>
							</v-col>
							<v-col class="pb-0">
								<v-text-field
									:value="new Date(form.CREATED_AT).toLocaleDateString('pt-BR', { hour: 'numeric', minute: 'numeric', second: 'numeric' })"
									filled
									readonly
									label="Criada em"
								/>
							</v-col>
							<v-col class="pb-0">
								<v-text-field
									:value="new Date(form.UPDATED_AT).toLocaleDateString('pt-BR', { hour: 'numeric', minute: 'numeric', second: 'numeric' })"
									filled
									readonly
									label="Atualizada em"
								/>
							</v-col>
						</v-row>
						<v-text-field
							:value="form.CNPJ"
							filled
							readonly
							label="CNPJ"
						/>
						<v-text-field
							:value="form.NOTA_FISCAL"
							filled
							readonly
							label="Nota fiscal"
						/>
						<v-text-field
							:value="form.CONTATO"
							filled
							readonly
							label="Contato"
						/>
						<v-text-field
							:value="form.TELEFONE"
							filled
							readonly
							label="Telefone"
						/>
						<v-text-field
							:value="form.EMAIL"
							filled
							readonly
							label="E-mail"
						/>
						<v-text-field
							:value="form.NOME_MOTIVO_SOL_PRORROGACAO"
							filled
							readonly
							label="Motivo"
						/>
						<v-text-field
							:value="form.JUSTIFICATIVA"
							filled
							readonly
							label="Justificativa"
						/>
						<v-select
							v-model="form.ID_STATUS_SOLICITACAO"
							:items="statusList"
							item-value="ID_STATUS_SOLICITACAO"
							item-text="NOME"
							label="Status"
							outlined
						/>
						<v-textarea
							v-model="form.OBSERVACAO"
							outlined
							label="Observação"
							placeholder="digite uma observação para o atendimento"
							maxlength="500"
							counter
						/>
						<v-layout justify-center>
							<v-btn
								large
								color="primary"
								@click="atualizarSolicitacao"
							>
								<v-icon left>
									mdi-check
								</v-icon>
								Atualizar Solicitação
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
					ID_SOL_PRORROGACAO: null,
					CREATED_AT: null,
					UPDATED_AT: null,
					CNPJ: null,
					NOTA_FISCAL: null,
					CONTATO: null,
					TELEFONE: null,
					EMAIL: null,
					NOME_MOTIVO_SOL_PRORROGACAO: null,
					JUSTIFICATIVA: null,
					ID_STATUS_SOLICITACAO: null,
					OBSERVACAO: null
				},
				statusList: []
			};
		},

		created() {
			this.fetchSolicitacao();
			this.fetchStatusList();
		},

		methods: {
			async fetchSolicitacao() {
				try {
					const response = await api.getSolProrrogacaoByID(this.$route.params.id);

					this.form = response.data;
				} catch (error) {
					console.log(error);
				}
			},

			async fetchStatusList() {
				try {
					const response = await api.getStatusSolicitacao();

					this.statusList = response.data;
				} catch (error) {
					console.log(error);
				}
			},

			async atualizarSolicitacao() {
				try {
					await api.updateSolProrrogacao(this.form.ID_SOL_PRORROGACAO, this.form);

					this.$root.$emit('message', { text: 'Solicitação atualizada com sucesso!' });
				} catch (error) {
					this.$root.$emit('message', { text: 'Erro ao atualizar a solicitação.', color: 'error' });
				}
			}
		}
	};
</script>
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
							<v-col>
								<v-text-field
									v-model="form.CNPJ"
									v-mask="'##.###.###/####-##'"
									label="CNPJ"
									:rules="[$rules.required, $rules.cnpj]"
									maxlength="100"
								/>
							</v-col>
							<v-col>
								<v-text-field
									v-model="form.NOTA_FISCAL"
									label="Nota Fiscal"
									:rules="[$rules.required]"
									maxlength="100"
								/>
							</v-col>
						</v-row>
						<v-select
							v-model="form.ID_MOTIVO_SOL_PRORROGACAO"
							label="Motivo da Solicitação"
							no-data-text="-- carregando opções --"
							:items="motivosProrrogacao"
							item-value="ID_MOTIVO_SOL_PRORROGACAO"
							item-text="NOME"
							:rules="[$rules.required]"
						/>
						<v-text-field
							v-model="form.CONTATO"
							label="Contato"
							:rules="[$rules.required]"
							maxlength="100"
						/>
						<v-row>
							<v-col>
								<v-text-field
									v-model="form.TELEFONE"
									v-mask="['(##) ####-####', '(##) #####-####']"
									label="Telefone"
									:rules="[$rules.required]"
									maxlength="100"
								/>
							</v-col>
							<v-col>
								<v-text-field
									v-model="form.EMAIL"
									label="E-mail"
									type="email"
									:rules="[$rules.required, $rules.email]"
									maxlength="100"
								/>
							</v-col>
						</v-row>
						<v-textarea
							v-model="form.JUSTIFICATIVA"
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
					NOTA_FISCAL: null,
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
			} catch (error) {
				// console.log(error);
			}
		},

		methods: {
			async enviarSolicitacao() {
				try {
					if (this.$refs.form.validate()) {
						await api.saveSolProrrogacao(this.form);

						this.$refs.form.reset();

						this.$root.$emit('message', { text: 'Sua solicitação foi enviada com sucesso!' });
					}
				} catch (error) {
					// console.log(error);
					this.$root.$emit('message', { text: 'Erro ao salvar a solicitação.', color: 'error' });
				}
			}
		}
	};
</script>
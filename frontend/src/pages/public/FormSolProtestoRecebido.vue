<template>
	<v-row>
		<v-col
			cols="6"
			offset="3"
		>
			<v-card>
				<v-card-title class="primary--text">
					Aviso de Protesto Recebido
				</v-card-title>
				<v-card-text>
					<v-form
						ref="form"
						@submit.prevent="enviarSolicitacao"
					>
						<v-text-field
							v-model="form.CNPJ"
							v-mask="'##.###.###/####-##'"
							label="CNPJ"
							:rules="[$rules.required, $rules.cnpj]"
							maxlength="100"
						/>
						<v-text-field
							v-model="form.RAZAO_SOCIAL"
							label="Razão Social"
							:rules="[$rules.required]"
							maxlength="100"
						/>
						<v-text-field
							v-model="form.NOTA_FISCAL"
							label="Nota Fiscal"
							:rules="[$rules.required]"
							maxlength="100"
						/>
						<v-row>
							<v-col>
								<v-text-field
									v-model="form.DATA_VENCIMENTO"
									v-mask="'##/##/####'"
									label="Data de Vencimento"
									:rules="[$rules.required, $rules.brazilDate]"
									maxlength="10"
								/>
							</v-col>
							<v-col>
								<v-text-field
									ref="inputValor"
									v-model="form.VALOR"
									v-money="money"
									label="Valor"
									prefix="R$"
									:rules="[$rules.required, validateMoney]"
									validate-on-blur
									maxlength="100"
								/>
							</v-col>
						</v-row>
						<v-select
							v-model="form.ID_MOTIVO_SOL_PROTESTO"
							label="Motivo da Solicitação"
							:items="motivosProtesto"
							item-value="ID_MOTIVO_SOL_PROTESTO"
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
						<v-file-input
							v-model="form.FILE_AVISO_CARTORIO"
							label="Anexo"
							:prepend-icon="null"
							show-size
							:rules="[$rules.required, $rules.fileSize(500)]"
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
	import { VMoney } from 'v-money';
	import api from '../../services/api';

	export default {
		directives: { money: VMoney },
		data() {
			return {
				form: {
					CNPJ: null,
					RAZAO_SOCIAL: null,
					NOTA_FISCAL: null,
					DATA_VENCIMENTO: null,
					VALOR: null,
					ID_MOTIVO_SOL_PROTESTO: null,
					CONTATO: null,
					TELEFONE: null,
					EMAIL: null,
					JUSTIFICATIVA: null,
					FILE_AVISO_CARTORIO: null
				},
				motivosProtesto: [],
				money: {
					precision: 2,
					decimal: ',',
					thousands: '.',
					prefix: '',
					masked: false
				}
			};
		},

		async created() {
			try {
				const response = await api.getMotivosProtesto();

				this.motivosProtesto = response.data;
			} catch (error) {
				// console.log(error);
			}
		},

		methods: {
			validateMoney(value) {
				if (value) {
					return value !== '0,00' || 'Valor inválido';
				}

				return true;
			},

			async enviarSolicitacao() {
				try {
					if (this.$refs.form.validate()) {
						await api.saveSolProtesto(this.form);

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
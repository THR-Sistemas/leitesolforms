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
							<v-col>
								<v-text-field
									v-model="form.NOTA_FISCAL"
									label="Nota Fiscal"
									:rules="[$rules.required]"
									maxlength="100"
								/>
							</v-col>
							<v-col>
								<v-text-field
									v-model="form.DATA_EMISSAO"
									v-mask="'##/##/####'"
									label="Data de Emissão"
									:rules="[$rules.required, $rules.brazilDate, $rules.brazilDatePast]"
									maxlength="10"
								/>
							</v-col>
						</v-row>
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
						<v-select
							v-model="form.BANCO"
							label="Banco"
							:rules="[$rules.required]"
							:items="bancosList"
						/>
						<v-row>
							<v-col>
								<v-text-field
									v-model="form.AGENCIA"
									label="Agência"
									:rules="[$rules.required]"
									maxlength="100"
								/>
							</v-col>
							<v-col>
								<v-text-field
									v-model="form.CONTA_CORRENTE"
									label="Conta Corrente"
									:rules="[$rules.required]"
									maxlength="100"
								/>
							</v-col>
						</v-row>
						<v-file-input
							v-model="form.FILE_NFD"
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
	import bancos from '../../helpers/bancos.json';
	import api from '../../services/api';

	export default {
		directives: { money: VMoney },
		data() {
			return {
				form: {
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
				},
				money: {
					precision: 2,
					decimal: ',',
					thousands: '.',
					prefix: '',
					masked: false
				}
			};
		},

		computed: {
			bancosList() {
				return bancos;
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
						await api.saveSolPagamento(this.form);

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
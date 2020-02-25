<template>
	<v-card>
		<v-card-title>
			Solicitação de Pagamento de Devolução
		</v-card-title>
		<v-card-text>
			<v-form
				ref="form"
				@submit.prevent="enviarSolicitacao"
			>
				<v-text-field
					v-model="form.notaFiscal"
					label="Nota Fiscal"
					:rules="[$rules.required]"
					maxlength="100"
				/>
				<v-text-field
					v-model="form.dataEmissao"
					v-mask="'##/##/####'"
					label="Data de Emissão"
					:rules="[$rules.required, $rules.brazilDate, $rules.brazilDatePast]"
					maxlength="10"
				/>
				<v-text-field
					v-model="form.valor"
					v-money="money"
					label="Valor"
					prefix="R$"
					:rules="[$rules.required, validateMoney]"
					validate-on-blur
					maxlength="100"
				/>
				<v-text-field
					v-model="form.contato"
					label="Contato"
					:rules="[$rules.required]"
					maxlength="100"
				/>
				<v-text-field
					v-model="form.telefone"
					v-mask="['(##) ####-####', '(##) #####-####']"
					label="Telefone"
					:rules="[$rules.required]"
					maxlength="100"
				/>
				<v-text-field
					v-model="form.email"
					label="E-mail"
					type="email"
					:rules="[$rules.required, $rules.email]"
					maxlength="100"
				/>
				<v-text-field
					v-model="form.cnpj"
					v-mask="'##.###.###/####-##'"
					label="CNPJ (igual do do titular da compra)"
					:rules="[$rules.required, $rules.cnpj]"
					maxlength="100"
				/>
				<v-select
					v-model="form.banco"
					label="Banco"
					:rules="[$rules.required]"
					:items="bancosList"
				/>
				<v-text-field
					v-model="form.agencia"
					label="Agência"
					:rules="[$rules.required]"
					maxlength="100"
				/>
				<v-text-field
					v-model="form.contaCorrente"
					label="Conta Corrente"
					:rules="[$rules.required]"
					maxlength="100"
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
</template>

<script>
	import { VMoney } from 'v-money';
	import bancos from '../helpers/bancos.json';
	import api from '../services/api';

	export default {
		directives: { money: VMoney },
		data() {
			return {
				form: {
					notaFiscal: null,
					dataEmissao: null,
					valor: null,
					contato: null,
					telefone: null,
					email: null,
					cnpj: null,
					banco: null,
					agencia: null,
					contaCorrente: null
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
						const response = await api.saveSolPagamento(this.form);

						console.log(response.data);

						this.$refs.form.reset();
					}
				} catch (error) {
					console.log(error);
				}
			}
		}
	};
</script>
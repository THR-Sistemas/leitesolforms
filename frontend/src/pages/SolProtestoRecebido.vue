<template>
	<v-card>
		<v-card-title>
			Aviso de Protesto Recebido
		</v-card-title>
		<v-card-text>
			<v-form
				ref="form"
				@submit.prevent="enviarSolicitacao"
			>
				<v-text-field
					v-model="form.cnpj"
					v-mask="'##.###.###/####-##'"
					label="CNPJ"
					:rules="[$rules.required, $rules.cnpj]"
					maxlength="100"
				/>
				<v-text-field
					v-model="form.razaoSocial"
					label="Razão Social"
					:rules="[$rules.required]"
					maxlength="100"
				/>
				<v-text-field
					v-model="form.notaFiscal"
					label="Nota Fiscal"
					:rules="[$rules.required]"
					maxlength="100"
				/>
				<v-text-field
					v-model="form.dataVencimento"
					v-mask="'##/##/####'"
					label="Data de Vencimento"
					:rules="[$rules.required, $rules.brazilDate]"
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
				<v-select
					v-model="form.motivoSolicitacao"
					label="Motivo da Solicitação"
					:items="[{value: 1, text: 'Opção 1'}, {value: 2, text: 'Opção 2'}, {value: 3, text: 'Opção 3'}]"
					:rules="[$rules.required]"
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
				<v-file-input
					v-model="form.anexo"
					label="Anexo"
					:prepend-icon="null"
					show-size
					:rules="[validateFileSize]"
				/>
				<v-textarea
					v-model="form.justificativa"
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
</template>

<script>
	import { VMoney } from 'v-money';

	import api from '../services/api';

	export default {
		directives: { money: VMoney },
		data() {
			return {
				form: {
					cnpj: null,
					razaoSocial: null,
					notaFiscal: null,
					dataVencimento: null,
					valor: null,
					motivoSolicitacao: null,
					contato: null,
					telefone: null,
					email: null,
					anexo: null,
					justificativa: null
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

		methods: {
			validateMoney(value) {
				if (value) {
					return value !== '0,00' || 'Valor inválido';
				}

				return true;
			},

			validateFileSize(value) {
				if (value) {
					return value.size < 500000 || 'Deve ser menor que 500kB';
				}

				return true;
			},

			async enviarSolicitacao() {
				try {
					if (this.$refs.form.validate()) {
						const response = await api.saveSolProtesto(this.form);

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
<template>
	<v-card>
		<v-card-title>
			Solicitação de Prorrogação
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
					v-model="form.notaFiscal"
					label="Nota Fiscal"
					:rules="[$rules.required]"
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
	import api from '../services/api';

	export default {
		data() {
			return {
				form: {
					cnpj: null,
					notaFiscal: null,
					motivoSolicitacao: null,
					contato: null,
					telefone: null,
					email: null,
					justificativa: null
				}
			};
		},

		methods: {
			async enviarSolicitacao() {
				try {
					// if (this.$refs.form.validate()) {
					const response = await api.saveSolProrrogacao(this.form);

					console.log(response.data);

					this.$refs.form.reset();
					// }
				} catch (error) {
					console.log(error);
				}
			}
		}
	};
</script>
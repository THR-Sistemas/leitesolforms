<template>
	<v-row>
		<v-col
			cols="6"
			offset="3"
		>
			<v-card>
				<v-card-title class="primary--text">
					RCA
				</v-card-title>
				<v-card-text>
					<v-form
						ref="form"
						@submit.prevent="enviarSolicitacao"
					>
						<v-row>
							<v-col class="pb-0">
								<v-text-field
									:value="form.ID_RCA"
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
									label="Criado em"
								/>
							</v-col>
							<v-col class="pb-0">
								<v-text-field
									:value="new Date(form.UPDATED_AT).toLocaleDateString('pt-BR', { hour: 'numeric', minute: 'numeric', second: 'numeric' })"
									filled
									readonly
									label="Atualizado em"
								/>
							</v-col>
						</v-row>
						<v-text-field
							:value="form.EMPRESA"
							filled
							readonly
							label="Empresa"
						/>
						<v-text-field
							:value="form.ENDERECO"
							filled
							readonly
							label="Endereço"
						/>
						<v-row>
							<v-col
								cols="10"
								class="pb-0"
							>
								<v-text-field
									:value="form.CIDADE"
									filled
									readonly
									label="Cidade"
								/>
							</v-col>
							<v-col class="pb-0">
								<v-text-field
									:value="form.ESTADO"
									filled
									readonly
									label="Estado"
								/>
							</v-col>
						</v-row>
						<v-row>
							<v-col class="pb-0">
								<v-text-field
									:value="form.TELEFONE_FIXO"
									filled
									readonly
									label="Telefone fixo"
								/>
							</v-col>
							<v-col class="pb-0">
								<v-text-field
									:value="form.TELEFONE_CELULAR"
									filled
									readonly
									label="Telefone celular"
								/>
							</v-col>
						</v-row>
						<v-text-field
							:value="form.RESPONSAVEL_COMERCIAL"
							filled
							readonly
							label="Responsável comercial"
						/>
						<v-text-field
							:value="form.MARCAS_REPRESENTADAS"
							filled
							readonly
							label="Marcas representadas"
						/>
						<v-text-field
							:value="form.REGIAO_ATUACAO"
							filled
							readonly
							label="Região de atuação"
						/>

						<v-layout justify-space-between>
							<v-btn
								large
								outlined
								color="primary"
								:href="`${$root.config.CURRICULUM_APRESENTACAO_UPLOAD_PATH}/${form.FILE_CURRICULUM_APRESENTACAO}`"
							>
								<v-icon left>
									mdi-file-download-outline
								</v-icon>
								Baixar anexo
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
					ID_RCA: null,
					CREATED_AT: null,
					EMPRESA: null,
					ENDERECO: null,
					CIDADE: null,
					ESTADO: null,
					TELEFONE_CELULAR: null,
					TELEFONE_FIXO: null,
					RESPONSAVEL_COMERCIAL: null,
					MARCAS_REPRESENTADAS: null,
					REGIAO_ATUACAO: null,
					FILE_CURRICULUM_APRESENTACAO: null
				}
			};
		},

		created() {
			this.fetchSolicitacao();
		},

		methods: {
			async fetchSolicitacao() {
				try {
					const response = await api.getRCAByID(this.$route.params.id);

					this.form = response.data;
				} catch (error) {
					console.log(error);
				}
			}
		}
	};
</script>
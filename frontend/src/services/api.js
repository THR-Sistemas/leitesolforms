import axios from 'axios';

const api = axios.create({
	// baseURL: 'https://gloplus-api.glitch.me'
	baseURL: 'http://localhost:3000'
});

api.interceptors.request.use(async request => {
	// const userData = await storage.getUserData();

	// if (userData) {
	// 	request.headers.Authorization = `Bearer ${userData.token}`;
	// }

	return request;
},
error => {
	return Promise.reject(error);
});

api.interceptors.response.use(response => {
	return response;
},
error => {
	return Promise.reject(error.response);
});

export default {
	getMotivosProrrogacao() {
		return api.get('/solprorrogacao/motivo');
	},

	getMotivosProtesto() {
		return api.get('/solprotesto/motivo');
	},

	saveSolProrrogacao(data) {
		return api.post('/solprorrogacao', data);
	},

	saveSolPagamento(data) {
		const fd = new FormData();

		fd.append('NOTA_FISCAL', data.NOTA_FISCAL);
		fd.append('DATA_EMISSAO', data.DATA_EMISSAO);
		fd.append('VALOR', data.VALOR);
		fd.append('CONTATO', data.CONTATO);
		fd.append('TELEFONE', data.TELEFONE);
		fd.append('EMAIL', data.EMAIL);
		fd.append('CNPJ', data.CNPJ);
		fd.append('BANCO', data.BANCO);
		fd.append('AGENCIA', data.AGENCIA);
		fd.append('CONTA_CORRENTE', data.CONTA_CORRENTE);
		fd.append('FILE_NFD', data.FILE_NFD);

		return api.post('/solpagamento', fd);
	},

	saveSolProtesto(data) {
		const fd = new FormData();

		fd.append('CNPJ', data.CNPJ);
		fd.append('RAZAO_SOCIAL', data.RAZAO_SOCIAL);
		fd.append('NOTA_FISCAL', data.NOTA_FISCAL);
		fd.append('DATA_VENCIMENTO', data.DATA_VENCIMENTO);
		fd.append('VALOR', data.VALOR);
		fd.append('ID_MOTIVO_SOL_PROTESTO', data.ID_MOTIVO_SOL_PROTESTO);
		fd.append('CONTATO', data.CONTATO);
		fd.append('TELEFONE', data.TELEFONE);
		fd.append('EMAIL', data.EMAIL);
		fd.append('JUSTIFICATIVA', data.JUSTIFICATIVA);
		fd.append('FILE_AVISO_CARTORIO', data.FILE_AVISO_CARTORIO);

		return api.post('/solprotesto', fd);
	}
};
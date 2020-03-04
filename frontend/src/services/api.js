import axios from 'axios';

const api = axios.create({ baseURL: 'http://localhost:3000/api' });

api.interceptors.request.use(async request => {
	const userData = localStorage.getItem('USER') ? JSON.parse(localStorage.getItem('USER')) : null;

	if (userData) {
		request.headers.Authorization = `Bearer ${userData.TOKEN}`;
	}

	return request;
},
error => {
	return Promise.reject(error);
});

api.interceptors.response.use(response => {
	return response;
},
error => {
	if (error.response && error.response.data) {
		const message = error.response.data.error;

		if (message === 'Token expirado.') {
			localStorage.removeItem('USER');
			location.href = '/login';
		}
	}

	return Promise.reject(error.response);
});

export default {
	getMotivosProrrogacao() {
		return api.get('/solprorrogacao/motivo');
	},

	getMotivosProtesto() {
		return api.get('/solprotesto/motivo');
	},

	getMunicipiosByUF(uf) {
		return api.get(`/municipio/${uf}`);
	},

	getSolProrrogacaoList(page = 1) {
		return api.get('/admin/solprorrogacao', { params: { page } });
	},

	getSolProrrogacaoByID(id) {
		return api.get(`/admin/solprorrogacao/${id}`);
	},

	getSolPagamentoList(page = 1) {
		return api.get('/admin/solpagamento', { params: { page } });
	},

	getSolPagamentoByID(id) {
		return api.get(`/admin/solpagamento/${id}`);
	},

	getSolProtestoList(page = 1) {
		return api.get('/admin/solprotesto', { params: { page } });
	},

	getSolProtestoByID(id) {
		return api.get(`/admin/solprotesto/${id}`);
	},

	getRCAList(page = 1) {
		return api.get('/admin/rca', { params: { page } });
	},

	getRCAByID(id) {
		return api.get(`/admin/rca/${id}`);
	},

	login(data) {
		return api.post('/admin/login', data);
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
	},

	saveCadastroRCA(data) {
		const fd = new FormData();

		fd.append('EMPRESA', data.EMPRESA);
		fd.append('ENDERECO', data.ENDERECO);
		fd.append('CIDADE', data.CIDADE);
		fd.append('ESTADO', data.ESTADO);
		fd.append('TELEFONE_CELULAR', data.TELEFONE_CELULAR);
		fd.append('TELEFONE_FIXO', data.TELEFONE_FIXO);
		fd.append('RESPONSAVEL_COMERCIAL', data.RESPONSAVEL_COMERCIAL);
		fd.append('MARCAS_REPRESENTADAS', data.MARCAS_REPRESENTADAS);
		fd.append('REGIAO_ATUACAO', data.REGIAO_ATUACAO);
		fd.append('FILE_CURRICULUM_APRESENTACAO', data.FILE_CURRICULUM_APRESENTACAO);

		return api.post('/rca', fd);
	}
};
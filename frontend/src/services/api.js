import axios from 'axios';

const api = axios.create({ baseURL: window.Config.API_URL });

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
        const message = error.response.data.message;

        if (message === 'Token expirado.') {
            localStorage.removeItem('USER');
            location.href = '/login';
        }
    }

    return Promise.reject(error);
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

    getStatusSolicitacao() {
        return api.get('/admin/statussolicitacao');
    },

    getStatusRCA() {
        return api.get('/admin/statusrca');
    },

    // solicitação de prorrogação
    getSolProrrogacaoList(page = 1, status = 0) {
        return api.get('/admin/solprorrogacao', { params: { page, status } });
    },

    getSolProrrogacaoByID(id) {
        return api.get(`/admin/solprorrogacao/${id}`);
    },

    updateSolProrrogacao(id, data) {
        return api.put(`/admin/solprorrogacao/${id}`, data);
    },

    sendMailSolProrrogacao(id) {
        return api.post(`/admin/solprorrogacao/${id}/sendmail`);
    },

    // solicitação de pagamento
    getSolPagamentoList(page = 1, status = 0) {
        return api.get('/admin/solpagamento', { params: { page, status } });
    },

    getSolPagamentoByID(id) {
        return api.get(`/admin/solpagamento/${id}`);
    },

    updateSolPagamento(id, data) {
        return api.put(`/admin/solpagamento/${id}`, data);
    },

    sendMailSolPagamento(id) {
        return api.post(`/admin/solpagamento/${id}/sendmail`);
    },

    // solicitação de aviso de protesto
    getSolProtestoList(page = 1, status = 0) {
        return api.get('/admin/solprotesto', { params: { page, status } });
    },

    getSolProtestoByID(id) {
        return api.get(`/admin/solprotesto/${id}`);
    },

    updateSolProtesto(id, data) {
        return api.put(`/admin/solprotesto/${id}`, data);
    },

    sendMailSolProtesto(id) {
        return api.post(`/admin/solprotesto/${id}/sendmail`);
    },

    // rca
    getRCAList(page = 1, status = 0) {
        return api.get('/admin/rca', { params: { page, status } });
    },

    getRCAByID(id) {
        return api.get(`/admin/rca/${id}`);
    },

    updateRCA(id, data) {
        return api.put(`/admin/rca/${id}`, data);
    },

    sendMailRCA(id) {
        return api.post(`/admin/rca/${id}/sendmail`);
    },

    login(data) {
        return api.post('/admin/login', data);
    },

    saveSolProrrogacao(data) {
        return api.post('/solprorrogacao', data);
    },

    saveSolPagamento(data) {
        const fd = new FormData();

        fd.append('CNPJ', data.CNPJ);
        fd.append('RAZAO_SOCIAL', data.RAZAO_SOCIAL);
        fd.append('NOTA_FISCAL', data.NOTA_FISCAL);
        fd.append('NOTA_FISCAL_SERIE', data.NOTA_FISCAL_SERIE);
        fd.append('DATA_EMISSAO', data.DATA_EMISSAO);
        fd.append('VALOR', data.VALOR);
        fd.append('CONTATO', data.CONTATO);
        fd.append('TELEFONE', data.TELEFONE);
        fd.append('EMAIL', data.EMAIL);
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
        fd.append('NOTA_FISCAL_SERIE', data.NOTA_FISCAL_SERIE);
        fd.append('PARCELA', data.PARCELA);
        fd.append('DATA_VENCIMENTO_ORIGINAL', data.DATA_VENCIMENTO_ORIGINAL);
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

export { api };
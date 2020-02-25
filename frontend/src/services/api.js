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
	saveSolProrrogacao(data) {
		return api.post('/solprorrogacao', data);
	},

	saveSolPagamento(data) {
		return api.post('/solpagamento', data);
	},

	saveSolProtesto(data) {
		return api.post('/solprotesto', data);
	}
};
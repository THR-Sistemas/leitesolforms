window.Config = {
    ROUTER_MODE: 'history',

    ROUTER_BASE: '/forms',

    // url para acessar a api
    // API_URL: '/api-forms/public/api',
    API_URL: 'http://localhost:3000/api',

    // caminho dos arquivos da página admin/SolPagamento/Detail.vue
    // caminho completo no servidor: public/uploads/NFD
    NFD_UPLOAD_FOLDER: 'NFD',

    // caminho dos arquivos da página admin/SolProtesto/Detail.vue
    // caminho completo no servidor: public/uploads/AVISO_CARTORIO
    AVISO_CARTORIO_UPLOAD_FOLDER: 'AVISO_CARTORIO',

    // caminho dos arquivos da página admin/RCA/Detail.vue
    // caminho completo no servidor: public/uploads/CURRICULUM_APRESENTACAO
    CURRICULUM_APRESENTACAO_UPLOAD_FOLDER: 'CURRICULUM_APRESENTACAO',

    // tamanho máximo para upload de arquivo em KB
    FILE_MAX_SIZE: 800,

    // extensões de arquivo permitidas para upload
    FILE_ALLOWED_EXTENSIONS: ['.jpg', '.png', '.pdf', '.doc', '.docx', '.odt', '.txt', '.ppt', '.pptx']
};
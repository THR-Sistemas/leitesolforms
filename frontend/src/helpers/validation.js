import { parse, isValid, isBefore, isAfter } from 'date-fns';

function validaCNPJ(s) {
    let cnpj = s.replace(/[^\d]+/g, '');

    // Valida a quantidade de caracteres
    if (cnpj.length !== 14)
    { return false; }

    // Elimina inválidos com todos os caracteres iguais
    if (/^(\d)\1+$/.test(cnpj))
    { return false; }

    // Cáculo de validação
    let t = cnpj.length - 2,
        d = cnpj.substring(t),
        d1 = parseInt(d.charAt(0)),
        d2 = parseInt(d.charAt(1)),
        calc = x => {
            let n = cnpj.substring(0, x),
                y = x - 7,
                s = 0,
                r = 0;

            for (let i = x; i >= 1; i--) {
                s += n.charAt(x - i) * y--;
                if (y < 2)
                { y = 9; }
            }

            r = 11 - s % 11;
            return r > 9 ? 0 : r;
        };

    return calc(t) === d1 && calc(t + 1) === d2;
}

function validaEmail(email) {
    // eslint-disable-next-line no-useless-escape
    var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;

    return re.test(email);
}

export default {
    required: value => {
        return !!value || 'Preenchimento obrigatório';
    },

    min: length => {
        return value => {
            if (value) {
                return value.toString().length >= length || `Não pode ser menor que ${length}`;
            }

            return true;
        };
    },

    max: length => {
        return value => {
            if (value) {
                return value.toString().length <= length || `Não pode ser maior que ${length}`;
            }

            return true;
        };
    },

    cnpj: value => {
        if (value) {
            return validaCNPJ(value) || 'CNPJ inválido';
        }

        return true;
    },

    email: value => {
        if (value) {
            return validaEmail(value) || 'E-mail inválido';
        }

        return true;
    },

    brazilDate: value => {
        if (value) {
            if (value.length < 10) {
                return 'Data inválida';
            }

            const d = parse(value, 'dd/MM/yyyy', new Date());

            return isValid(d) || 'Data inválida';
        }

        return true;
    },

    brazilDatePast: (compareDate = new Date(), message = 'Data inválida') => {
        return value => {
            if (value) {
                if (value.length < 10) {
                    return 'Data inválida';
                }

                const d = parse(value, 'dd/MM/yyyy', new Date());

                return isBefore(d, compareDate) || message;
            }

            return true;
        };
    },

    brazilDateFuture: (compareDate = new Date(), message = 'Data inválida') => {
        return value => {
            if (value) {
                if (value.length < 10) {
                    return 'Data inválida';
                }

                const d = parse(value, 'dd/MM/yyyy', new Date());

                return isAfter(d, compareDate) || message;
            }

            return true;
        };
    },

    fileSize: (size = 500) => {
        return value => {
            if (value) {
                const s = size * 1024;
                return value.size < s || `Deve ser menor que ${size}kB`;
            }

            return true;
        };
    },

    fileExtension: (extensions = []) => {
        return file => {
            if (file) {
                const fileExtension = `.${file.name.split('.').pop().toLowerCase()}`;

                return extensions.includes(fileExtension) || `Apenas estes arquivos são permitidos: ${extensions.join(', ')}.`;
            }

            return true;
        };
    }
};
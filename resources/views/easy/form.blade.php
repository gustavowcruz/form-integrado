<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Formulário Easy</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </head>
    <body>
        <form id="form-create" action="{{ route('easy.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome" class="form-control">
                <div class="invalid-feedback"></div> </div>

            <div class="form-group">
                <label for="descricao">Descrição</label>
                <input type="text" name="descricao" id="descricao" class="form-control">
                <div class="invalid-feedback"></div>
            </div>

            <button type="submit" id="btn-submit" class="btn btn-primary">Salvar</button>
        </form>
    </body>
</html>


<div id="alert-container" class="mt-3"></div>

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Configurar CSRF token para Axios
            axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]').value;

            const form = document.getElementById('form-create');
            const btnSubmit = document.getElementById('btn-submit');

            form.addEventListener('submit', function (e) {
                e.preventDefault(); // Impede o reload da página

                // 1. Resetar estados visuais (limpar erros anteriores)
                clearValidation(form);
                toggleLoading(true);

                // 2. Coletar dados
                const formData = new FormData(form);

                // 3. Enviar via Axios
                axios.post(form.action, formData)
                    .then(function (response) {
                        // SUCESSO (Status 200/201)
                        showGlobalFeedback('success', 'Registro salvo com sucesso!');
                        form.reset();
                        // Opcional: Redirecionar
                        // window.location.href = '/sucesso';
                    })
                    .catch(function (error) {
                        // ERRO DE VALIDAÇÃO (Status 422)
                        if (error.response && error.response.status === 422) {
                            const errors = error.response.data.errors;

                            // Itera sobre os erros retornados pelo Laravel
                            Object.keys(errors).forEach(field => {
                                showFieldError(field, errors[field][0]);
                            });

                            showGlobalFeedback('danger', 'Verifique os campos destacados.');
                        } else {
                            // Outros erros (500, etc)
                            showGlobalFeedback('danger', 'Ocorreu um erro inesperado no servidor.');
                        }
                    })
                    .finally(function () {
                        toggleLoading(false);
                    });
            });

            // --- Funções Auxiliares para Manter o Código Limpo ---

            function showFieldError(field, message) {
                // Busca o input pelo 'name' ou 'id'
                const input = form.querySelector(`[name="${field}"]`);
                if (input) {
                    input.classList.add('is-invalid'); // Classe do Bootstrap para borda vermelha
                    input.classList.remove('is-valid');

                    // Encontra a div de feedback próxima
                    const feedback = input.parentNode.querySelector('.invalid-feedback');
                    if (feedback) {
                        feedback.textContent = message;
                    }
                }
            }

            function clearValidation(formTarget) {
                // Remove classes de erro e limpa mensagens
                const inputs = formTarget.querySelectorAll('.is-invalid');
                inputs.forEach(input => {
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid'); // Feedback positivo visual (opcional)
                });

                const feedbacks = formTarget.querySelectorAll('.invalid-feedback');
                feedbacks.forEach(f => f.textContent = '');

                document.getElementById('alert-container').innerHTML = '';
            }

            function toggleLoading(isLoading) {
                btnSubmit.disabled = isLoading;
                btnSubmit.innerHTML = isLoading ?
                    '<span class="spinner-border spinner-border-sm"></span> Processando...' :
                    'Salvar';
            }

            function showGlobalFeedback(type, msg) {
                const container = document.getElementById('alert-container');
                container.innerHTML = `
                    <div class="alert alert-${type} alert-dismissible fade show">
                        ${msg}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                `;
            }
        });
    </script>

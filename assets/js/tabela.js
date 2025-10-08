$(document).ready(function() {
    $.extend( $.fn.dataTable.ext.type.order, {
        "custom-text-pre": function ( data ) {
            
            // 1. Remove todas as tags HTML (necessário para colunas com <div> vazia)
            let rawData = String(data).replace( /(<([^>]+)>)/ig, '' ); 
            
            // 2. Trata Nulos/Vazios: Retorna uma string que será ordenada por último
            if (rawData === null || rawData === undefined || rawData.trim() === '') {
                // 'zzzzz' garante que o vazio fique no final, após qualquer letra ou número.
                return 'zzzzzzzzzzzzzz'; 
            }
            
            // 3. Limpeza para Ordenação:
            let cleaned = rawData
                // a) Remove acentuação e converte para minúsculas
                .normalize("NFD").replace(/[\u0300-\u036f]/g, "") 
                .toLowerCase()
                
                // b) Remove caracteres de pontuação/aspas no início (ex: ' "Título' -> 'Título')
                .replace(/^["'.,\s]+/, '')
                
                // c) TRATAMENTO CRÍTICO (Prioridade de ordenação): 
                // Se o texto começar com um número, adicione um prefixo (como '00000') para 
                // garantir que ele seja ordenado DEPOIS das letras. Letras (a-z) < Números (0-9) neste caso.
                .replace(/^(\d+)/, 'z$1'); 

            return cleaned;
        }
    });

    $('#tabela_fichamento').DataTable({
        language: {
            url: "https://cdn.datatables.net/plug-ins/2.0.0/i18n/pt-BR.json"
        },
        scrollY: "400px", 
        scrollCollapse: true,
        paging: false, 
        
        "columnDefs": [
            {
                "orderable": false,
                "targets": 0
            },
           
            {
                "type": "num", 
                "targets": 3
            },

            {
                "type": "custom-text", 
                "targets": [1, 2, 4, 5, 6, 7, 8, 9, 10]
            }
        ]
    });
});


document.addEventListener('DOMContentLoaded', function() {
    
    const fichamentos = document.querySelectorAll('.fichamento');
    const assuntos = document.querySelectorAll('.assunto')
    
    fichamentos.forEach(fichamento => {
        fichamento.addEventListener('click', function() {
            const textoCompleto = this.getAttribute('title');
            alert(textoCompleto); 
        });
    });
    
    assuntos.forEach(assunto => {
        assunto.addEventListener('click', function() {
            const textoCompleto = this.getAttribute('title');
            alert(textoCompleto); 
        });
    });
});
$(document).ready(function() {
    $.extend( $.fn.dataTable.ext.type.order, {
        "custom-text-pre": function ( data ) {
            
            if (data === null || data === undefined || String(data).trim() === '') {
                return 'zzzzzzzzzzzzzz'; 
            }
            
            let cleaned = String(data)
                .normalize("NFD").replace(/[\u0300-\u036f]/g, "") 
                .toLowerCase()
                .replace(/^["'.,\s]+/, ''); 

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
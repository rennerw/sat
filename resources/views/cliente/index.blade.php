@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('content')

@push('css')
    <style>
        table {
            table-layout: fixed; /* Opcional: força a tabela a respeitar larguras e alturas fixas */
            width: 100%;
        }
        table tbody td{
            white-space: nowrap;      /* Impede que o texto pule para a linha de baixo */
            overflow: hidden;         /* Esconde o que sobrar */
            text-overflow: ellipsis;
            max-width: inherit;
            height: 30px !important;
        }

        table tbody tr{
            height: 30px !important;
        }
    </style>
@endpush

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12">
        <h2>Clientes</h2>
        <table class="table dataTable display compact table-hover" id="tblClientes">
            <thead class="">
              <tr>
                <th scope="col" class="col-1">ID</th>
                <th scope="col" class="col-2">Nome</th>
                <th scope="col" class="col-2">CPF</th>
                <th scope="col" class="col-2">Email</th>
                <th scope="col" class="col-3">Endereço</th>
                <th scope="col">Ações</th>
              </tr>
            </thead>
            <tbody>
                <tr class="overflow-hidden">
                    <td>Carregando...</td>
                    <td>Carregando...</td>
                    <td>Carregando...</td>
                    <td>Carregando...</td>
                    <td>Carregando...</td>
                    <td>Carregando...</td>
                </tr>
            </tbody>
        </table>
        {{-- $clientes->links() --}}
        </div>
    </div>
</div>
@endsection
@push("script")
<script>
    document.addEventListener("DOMContentLoaded", function() {
        $("#tblClientes").DataTable(
            {
                language: {
                    emptyTable: "Nenhum registro encontrado",
                    info: "Mostrando de _START_ até _END_ de _TOTAL_ registros",
                    infoEmpty: "Mostrando 0 até 0 de 0 registros",
                    infoFiltered: "(Filtrados de _MAX_ registros)",
                    lengthMenu: "_MENU_ resultados por página",
                    loadingRecords: "Carregando...",
                    processing: "Processando...",
                    zeroRecords: "Nenhum registro encontrado",
                    search: "Pesquisar nome",
                    oPaginate: {
                        sNext: "Próximo",
                        sPrevious: "Anterior",
                        sFirst: "Primeiro",
                        sLast: "Último"
                    },
                },
                serverSide: true,
                processing: true,
                ajax: {
                    url: '/cliente/datatable',
                    type: 'GET',
                    dataSrc: 'data'
                },
                ordering: true,
                paging: true,
                info: true,
                lengthMenu: [[10, 25, -1], [10, 25, "All"]],
                pageLength: 10,
                columns: [ 
                    {data: 'id'},
                    {data:'nome'},
                    {data:'cpf'},
                    {data:'email'},
                    {data:'endereco'},
                    {
                        data: null,
                        render: function(data, type, row){
                            return `
                            <div class='d-flex flex-row bd-highlight align-items-center justify-content-between'>
                            <a href="cliente/${row.id}/editar">Editar</a>
                            <form action="" method="post" style="margin: 0">
                                @csrf
                                @method("delete") 
                                <button type="button" class="btn btn-danger text-center" onclick="excluir(this,${row.id});">Excluir</button>
                            </form>
                            </div>
                            `
                        }

                    }
                ]
            }
        );
    });

    async function excluir(e, id){
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
            confirmButton: "btn btn-danger",
            cancelButton: "btn btn-light me-3"
        },
        buttonsStyling: false
        });
        swalWithBootstrapButtons.fire({
            title: "Certeza que quer excluir o cliente?",
            showCancelButton: true,
            confirmButtonText: "Excluir",
            reverseButtons: true
        }).then(async (result) => {
            const Toast = Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
            });
            if (result.isConfirmed) {
                const data = await axios.post('/api/cliente/'+id, $(e).parent()[0], {
                headers: {
                    'Content-Type': 'application/json'
                }
                })
                if(data.status === 200){
                    Toast.fire({
                        icon: "success",
                        title: "Cliente removido com sucesso"
                    });
                    $(e).closest('tr').fadeOut(800, function() {
                        $(this).remove()
                    });
                }
                else{
                    Toast.fire({
                        icon: "error",
                        title: "Erro ao remover cliente"
                    });
                }
                
            }
        });
    }
</script>
@endpush
$(document).ready(function(){
    $('.edit-button').on('click', function(e){
        e.preventDefault();
        let task = $(this).closest('.task');
        task.find('.progress').addClass('hidden');
        task.find('.task-description').addClass('hidden');
        task.find('.edit-task').removeClass('hidden');
    });

    $('.progress').on('click', function(e){
        if($(this).is(':checked')){
            $(this).addClass('done');
        }else {
            $(this).removeClass('done');
        }
    });

    $('.progress').on('change', function(){
        const id = $(this).data('task-id');
        const completed = $(this).is(':checked') ? 'true' : 'false';
        $.ajax({
            url: '../actions/updateprogress.php',
            method: 'POST',
            data: {
                id: id,
                completed: completed,
            },
            dataType: 'json',
            success: function(response){
                if(response.success){

                } else {
                    alert('Erro ao atualizar o status da tarefa.');
                }
            },
            error: function(){
                alert('Erro na requisição. Tente novamente.');
            }
        });
    });
});
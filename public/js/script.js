
$(document).ready(() => {
    $('#listcourse').on('click', () => {       
            $.post('/listcourse', data => { 
                $('.content').html(data)
                
            })
        })

    $('#listmodule').on('click', () => {       
            $.post('/listmodule', data => { 
                $('.content').html(data)
              
            })
        })

    $('#liststudent').on('click', () => {       
            $.post('/liststudent', data => { 
                $('.content').html(data)
              
            })
        })  
        
    $('#listclassroom').on('click', () => {       
            $.post('/listclassroom', data => { 
                $('.content').html(data)
              
            })
        })      


})
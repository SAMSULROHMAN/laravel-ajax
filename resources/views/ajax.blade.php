<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajax CRUD</title>
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css"
        integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/fontawesome.min.css"
        integrity="sha384-NvKbDTEnL+A8F/AA5Tc5kmMLSJHUO868P+lDtTpJIeQdGYaUIuLr4lVGOEA1OcMy" crossorigin="anonymous">
</head>

<body>
    <br>
    <div class="container">
        <div class="row">
            <div class="col-lg-offset-3">
                <div class="col-lg-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                AJAX CRUD <a href="#" id="addNew" class="pull-right" data-toggle="modal"
                                    data-target="#myModal">
                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                </a>
                            </h3>
                        </div>
                        <div class="panel-body">
                            <ul class="list-group">
                                <li class="list-group-item ourItem" data-toggle="modal" data-target="#myModal">Cras
                                    justo odio</li>
                                <li class="list-group-item ourItem" data-toggle="modal" data-target="#myModal">Dapibus
                                    ac facilisis in</li>
                                <li class="list-group-item ourItem" data-toggle="modal" data-target="#myModal">Morbi leo
                                    risus</li>
                                <li class="list-group-item ourItem" data-toggle="modal" data-target="#myModal">Porta ac
                                    consectetur ac</li>
                                <li class="list-group-item ourItem" data-toggle="modal" data-target="#myModal">
                                    Vestibulum at eros</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="myModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="title">Add New Item</h4>
                </div>
                <div class="modal-body">
                    <input type="text" placeholder="Write Item Here" id="addItem" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning" id="delete" data-dismiss="modal"
                        style="display: none">Delete</button>
                    <button type="button" class="btn btn-primary" id="saveChanges" style="display: none">Save
                        changes</button>
                    <button type="button" class="btn btn-primary" id="AddButton">Add Item</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- Latest c`ompiled and minified JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/js/bootstrap.min.js"
        integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous">
    </script>
    {{ csrf_field() }}
    <script>
        $(document).ready(function() {
            $('.ourItem').each(function() {
                $(this).click(function(event) {
                    const text = $(this).text()
                    $('#title').text('Edit Item')
                    $('#addItem').val(text)
                    $('#delete').show('400')
                    $('#saveChanges').show('400')
                    $('#AddButton').hide('400')
                })
            })
            
            $('#addNew').click(function(event){
                $('#title').text('Add New Item')
                $('#addItem').val('')
                $('#delete').hide('400')
                $('#saveChanges').hide('400')
                $('#AddButton').show('400')
            })

            // add new Item
            $('#AddButton').click(function(event){
                const text = $('#addItem').val()
                const request = {
                    'text' : text,
                    '_token' : $('input[name=_token]').val()
                }
                // Ajax Add Item
                $.post('ajax', request ,function(data){
                    console.log(data)
                })
            })
        })
    </script>
</body>

</html>

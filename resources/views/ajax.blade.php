<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajax CRUD</title>
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css"
        integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/fontawesome.min.css"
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
                        <div class="panel-body" id="items">
                            <ul class="list-group">
                                @foreach ($items as $item)
                                    <li class="list-group-item ourItem" data-toggle="modal" data-target="#myModal">
                                        {{ $item->item }}
                                        <input type="hidden" name="" id="itemId" value="{{ $item->id }}">
                                    </li>
                                @endforeach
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
                    <input type="hidden" name="" value="" id="id">
                    <input type="text" placeholder="Write Item Here" id="addItem" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning" id="delete" data-dismiss="modal"
                        style="display: none">Delete</button>
                    <button type="button" class="btn btn-primary" id="saveChanges" data-dismiss="modal" style="display: none">Save
                        changes</button>
                    <button type="button" class="btn btn-primary" id="AddButton" data-dismiss="modal">Add Item</button>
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
        $(document).ready(function () {
            $(document).on('click', '.ourItem', function (event) {
                var text = $(this).text()
                const id = $(this).find('#itemId').val()
                $('#title').text('Edit Item')
                var text = $.trim(text)
                $('#addItem').val(text)
                $('#delete').show('400')
                $('#saveChanges').show('400')
                $('#AddButton').hide('400')
                $('#id').val(id)
            })

            $(document).on('click', '#addNew', function (event) {
                $('#title').text('Add New Item')
                $('#addItem').val('')
                $('#delete').hide('400')
                $('#saveChanges').hide('400')
                $('#AddButton').show('400')
            })

            // add new Item
            $('#AddButton').click(function (event) {
                const text = $('#addItem').val()
                const request = {
                    'text': text,
                    '_token': $('input[name=_token]').val()
                }
                if (text == "") {
                    alert('Please type Anything for Item Fool')
                } else {
                    // Ajax Add Item
                    $.post('ajax', request, function (data) {
                        console.log(data)
                        $('#items').load(location.href + ' #items')
                    })   
                }
            })

            // Delete button
            $('#delete').click(function (event) {
                const id = $('#id').val()
                const requestDelete = {
                    'id': id,
                    '_token': $('input[name=_token]').val()
                }
                // Ajax Delete Item
                $.post('ajax/delete', requestDelete, function (data) {
                    $('#items').load(location.href + ' #items')
                    console.log(data)
                })
            })

            // Update button
            $('#saveChanges').click(function (event) {
                const id = $('#id').val()
                const value = $.trim($('#addItem').val())
                const requestUpdate = {
                    'id' : id,
                    'value': value,
                    '_token': $('input[name=_token]').val()
                }
                // Ajax Update Item
                $.post('ajax/update', requestUpdate, function (data) {
                    $('#items').load(location.href + ' #items')
                    console.log(data)
                })
            })
        })
    </script>
</body>

</html>
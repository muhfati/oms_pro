@if (session()->has('message') )
    <div class="row px-4">
        <div class="alert alert-success col-12" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <strong>Success!</strong> {{session()->get('message')}}
        </div>
    </div>
@elseif(session()->has('error'))
    <div class="row px-4">
        <div class="alert alert-warning col-12" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <strong>Error </strong> {{session()->get('error')}}
        </div>
    </div>
@else

@endif
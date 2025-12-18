<div class="d-flex justify-content-between">
    <h5 class="card-title">
        {{ $page_name }}
        @switch(Request::segment(count(Request::segments())))
            @case('edit')
                {{ trans('Edit') }}
                @break
            @case('create')
                {{ trans('Create') }}
                @break
            @default
        @endswitch
    </h5>
    <div class="my-auto">
        <a href="{{ $back_link }}" class="btn btn-sm btn-primary"> {{ trans('Back') }}</a>
    </div>
</div>

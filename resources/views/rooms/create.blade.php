@extends('layouts.app')

@section('content')
    @include('partials.event-header')

    <div class="mb-3 pt-3 pb-2">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center">
            <h2 class="h4">Create new room</h2>
        </div>
    </div>

    <form class="needs-validation" novalidate method="POST" action="{{ route('rooms.store', $event) }}">
        @csrf
        <div class="row">
            @include('partials.input', ['name' => 'name', 'id' => 'inputName', 'label' => 'Name'])
        </div>

        <div class="row">
            <div class="col-12 col-lg-4 mb-3">
                <label for="selectChannel">Channel</label>
                <select class="form-control @error('channel') is-invalid @enderror" id="selectChannel" name="channel">
                    @foreach($channels as $channel)
                        <option value="{{ $channel->id }}" @selected((string) old('channel') === (string) $channel->id)>{{ $channel->name }}</option>
                    @endforeach
                </select>
                @error('channel')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row">
            @include('partials.input', ['name' => 'capacity', 'id' => 'inputCapacity', 'label' => 'Capacity', 'type' => 'number'])
        </div>

        <hr class="mb-4">
        <button class="btn btn-primary" type="submit">Save room</button>
        <a href="{{ route('events.show', $event) }}" class="btn btn-link">Cancel</a>
    </form>
@endsection

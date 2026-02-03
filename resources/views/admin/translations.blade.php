@extends('layouts.admin')
@section('title', 'Admin')
@section('content')
    <div class="container-fluid" style="padding-left: 0; padding-right: 0;">
        {{-- content --}}
        <div class="container" style="margin-top: 10px;">

            <div class="row">
                <div class="col-xs-12"><b>Translations</b></div>
            </div>
            <table class="table table-bordered table-hover" style="border-color: lightgrey;">
                <thead>
                    <tr>
                        <th>LV</th>
                        <th>RU</th>
                        <th>EN</th>
                        <th style="width: 10%;">Sort</th>
                        <th>-</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($translations as $translation)
                        <tr>
                            <td colspan="5" style="border-bottom:none;">
                                <b>{{ Str::limit($translation->base, 50, '...') }}</b>
                            </td>
                        </tr>
                        <tr>
                            {{-- textarea fields --}}
                            @if (Str::startsWith($translation->base, 'tmodel') && Str::contains($translation->base, 'textarea'))
                                <form action="{{ route('admin.translations.update', [$translation]) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="id" value="{{ $translation->id }}">
                                    <td style="border-top:none;">
                                        <textarea name="lv" class="form-control" rows="12">{{ $translation->lv }}</textarea>
                                    </td>
                                    <td style="border-top:none;">
                                        <textarea name="ru" class="form-control" rows="12">{{ $translation->ru }}</textarea>
                                    </td>
                                    <td style="border-top:none;">
                                        <textarea name="en" class="form-control" rows="12">{{ $translation->en }}</textarea>
                                    </td>
                                    <td style="border-top:none; width: 10%;">
                                        <input type="text" name="order" value="{{ $translation->order }}"
                                            class="form-control">
                                    </td>
                                    <td style="border-top:none;"><button type="submit"
                                            class="btn btn-primary">Saglabāt</button></td>
                                </form>
                                {{-- input fields --}}
                            @else
                                <form action="{{ route('admin.translations.update', [$translation]) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="id" value="{{ $translation->id }}">
                                    <td style="border-top:none;">
                                        <input type="text" name="lv" value="{{ $translation->lv }}"
                                            class="form-control">
                                    </td>
                                    <td style="border-top:none;">
                                        <input type="text" name="ru" value="{{ $translation->ru }}"
                                            class="form-control">
                                    </td>
                                    <td style="border-top:none;">
                                        <input type="text" name="en" value="{{ $translation->en }}"
                                            class="form-control">
                                    </td>
                                    <td style="border-top:none; width: 10%;">
                                        <input type="text" name="order" value="{{ $translation->order }}"
                                            class="form-control">
                                    </td>
                                    <td style="border-top:none;">
                                        <button type="submit" class="btn btn-primary">Saglabāt</button>
                                    </td>
                                </form>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
@endsection

@section('scripts')

@endsection

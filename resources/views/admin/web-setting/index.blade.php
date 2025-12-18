@extends('layouts.admin')
@section('content')

    <main id="main" class="main">
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="d-flex justify-content-between mb-2">
                                <h5 class="card-title">{{ trans('Settings') }}</h5>
                                    <a href="{{ route('admin.setting.edit', $setting->id) }}" class="btn btn-sm btn-info my-auto">{{ trans('Edit Setting') }} </a>
                            </div>
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th>
                                            {{ trans('Name') }}
                                        </th>
                                        <td>
                                            {{ $setting->name ?? '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('Email') }}
                                        </th>
                                        <td>
                                            {{ $setting->email ?? '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('Contact') }}
                                        </th>
                                        <td>
                                            {{ $setting->contact ?? '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('Address') }}
                                        </th>
                                        <td>
                                            {{ $setting->address ?? '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('Facebook') }}
                                        </th>
                                        <td>
                                            {{ $setting->facebook_link ?? '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('Instagram') }}
                                        </th>
                                        <td>
                                            {{ $setting->instagram_link ?? '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('Linkedin') }}
                                        </th>
                                        <td>
                                            {{ $setting->linkedin_link ?? '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('Whatsapp') }}
                                        </th>
                                        <td>
                                            {{ $setting->whatsapp_link ?? '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('Twitter') }}
                                        </th>
                                        <td>
                                            {{ $setting->twitter_link ?? '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('Blogs') }}
                                        </th>
                                        <td>
                                            @if ($setting->is_blogs_offers)
                                                <span class="badge bg-success p-2 ms-2">{{ 'Offers' }}</span>
                                            @else
                                                <span class="badge bg-danger p-2 ms-2">{{ 'Not Offer' }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('Services') }}
                                        </th>
                                        <td>
                                            @if ($setting->is_services_offers)
                                                <span class="badge bg-success p-2 ms-2">{{ 'Offers' }}</span>
                                            @else
                                                <span class="badge bg-danger p-2 ms-2">{{ 'Not Offer' }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main><!-- End #main -->

@endsection

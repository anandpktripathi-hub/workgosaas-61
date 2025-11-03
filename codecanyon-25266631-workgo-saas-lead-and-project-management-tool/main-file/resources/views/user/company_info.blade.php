<div class="modal-body">
    <div class="row">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-md-10 col-xxl-12 col-md-12">
                <div class="px-0 card-body">
                    <div class="tab-content" id="pills-tabContent">
                        @php
                            $users = \App\Models\User::where('created_by', $id)->where('type', '!=', 'client')->get();
                        @endphp
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-4 text-center">
                                                <h6>{{ 'Total Users' }}</h6>
                                                <p class="text-sm mb-0" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Total Users') }}">
                                                    <i class="ti ti-users text-warning card-icon-text-space fs-5 mx-1"></i>
                                                    <span class="total_users fs-5">{{ $userData['total_users'] }}</span>
                                                </p>
                                            </div>
                                            <div class="col-4 text-center">
                                                <h6>{{ 'Active Users' }}</h6>
                                                <p class="text-sm mb-0"  data-bs-toggle="tooltip" data-bs-placement="top" title="{{__('Active Users')}}">
                                                    <i class="ti ti-users text-primary card-icon-text-space fs-5 mx-1"></i>
                                                    <span class="active_users fs-5">{{ $userData['active_users'] }}</span>
                                                </p>
                                            </div>
                                            <div class="col-4 text-center">
                                                <h6>{{ 'Disable Users' }}</h6>
                                                <p class="text-sm mb-0"  data-bs-toggle="tooltip" data-bs-placement="top" title="{{__('Disable Users')}}">
                                                    <i class="ti ti-users text-danger card-icon-text-space fs-5 mx-1"></i>
                                                    <span class="disable_users fs-5">{{ $userData['disable_users'] }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($users->count() >= 1)
                            <div class="row my-2 ">
                                @foreach ($users as $user)
                                    <div class="col-md-6 my-2 ">
                                        <div class="d-flex align-items-center justify-content-between list_colume_notifi pb-2">
                                            <div class="mb-3 mb-sm-0">
                                                <h6>
                                                    <img src="{{ !empty($user->avatar) ? asset(Storage::url($user->avatar)) : asset(Storage::url('avatar/avatar.png')) }}"
                                                        class="rounded border-2 border border-primary" alt="image" width="40" height="40">
                                                    <label for="user" class="form-label">{{ $user->name }}</label>
                                                </h6>
                                            </div>
                                            <div class="text-end ">
                                                <div class="form-check form-switch custom-switch-v1 mb-2">
                                                    <input type="checkbox" name="user_disable"
                                                        class="form-check-input input-primary is_disable" value="1"
                                                        data-id='{{ $user->id }}' data-company="{{ $id }}"
                                                        data-name="{{ __('user') }}"
                                                        {{ $user->is_disable == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="user_disable"></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="card">
                                <div class="card-body">
                                    <b><p class="text-center">{{ __('No users found.') }}</p></b>
                                </div>
                            </div>
                        @endif
                        {{-- </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).on("click", ".is_disable", function() {
        var id = $(this).attr('data-id');
        var company_id = $(this).attr('data-company');
        var is_disable = ($(this).is(':checked')) ? $(this).val() : 0;

        $.ajax({
            url: '{{ route('user.unable') }}',
            type: 'POST',
            data: {
                "is_disable": is_disable,
                "id": id,
                "company_id": company_id,
                "_token": "{{ csrf_token() }}",
            },
            success: function(data) {
                if (data.success) {
                    $('.total_users').text(data.userData.total_users);
                    $('.active_users').text(data.userData.active_users);
                    $('.disable_users').text(data.userData.disable_users);

                    show_toastr('success', data.success);
                } else {
                    show_toastr('error', data.error);

                }

            }
        });
    });
</script>

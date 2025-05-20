<div class="row">
    <?php
    $lang = Config::get('app.locale');
    $users = [];

    if (isset($brand) && isset($brand['id']))
        $users = Modules\Brand\Entities\BrandUser::where('brand_id', $brand['id'])->whereNull('deleted_at')->orderby('id', 'desc')->get();
    ?>
    <style>
        table {
            border-collapse:separate; 
            border-spacing: 0 1em;
        }
    </style>
    <div class="col-md-8">
        {{ Form::text('user_name', trans('brand::attributes.name'), $errors, $brand, ['required' => true]) }}
        {{ Form::text('user_nums', $lang == 'en' ?'Identify Number' :'الرقم التعريفي', $errors, $brand, ['required' => true]) }}
        {{ Form::text('user_collegue', $lang == 'en' ?'the College' :'الكليه', $errors, $brand) }}
        {{ Form::text('user_spec', $lang == 'en' ?'Specialization' :'التخصص', $errors, $brand) }}
        {{ Form::text('user_sex', $lang == 'en' ?'Sex' :'الجنس', $errors, $brand) }}
        {{ Form::text('user_nation', $lang == 'en' ?'Nationality' :'الجنسيه', $errors, $brand) }}

        <div class="text-center ">
            <input type="hidden" name="brands_users_upload" value="1">
            <input type="file" name="filemr" >
        </div>

        <hr>

        <table id="exampleftp" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>{{$lang == 'en' ?'#' :'#'}}</th>
                    <th>{{$lang == 'en' ?'Name' :'الاسم'}}</th>
                    <th>{{$lang == 'en' ?'Identify Number' :'الرقم التعريفي'}}</th>
                    <th>{{$lang == 'en' ?'the College' :'الكليه'}}</th>
                    <th>{{$lang == 'en' ?'Specialization' :'التخصص'}}</th>
                    <th>{{$lang == 'en' ?'Sex' :'الجنس'}}</th>
                    <th>{{$lang == 'en' ?'Nationality' :'الجنسيه'}}</th>
                     <th>{{$lang == 'en' ?'User' :'المستخدم'}}</th>
                    <th>{{$lang == 'en' ?'Accept' :'موافق'}}</th>
                    <th>{{$lang == 'en' ?'Not Accept' :'غير موافق'}}</th>
                    <th>{{$lang == 'en' ?'Delete' :'حذف'}}</th>
                </tr>
            </thead>
            <tbody>
                <?php $id = 1;
                ?>
                @foreach($users as $user)
                <tr>
                    <td>{{$id++}}</td>
                    <td>{{$user['name']}}</td>
                    <td>{{$user['nums']}}</td>
                    <td>{{$user['collegue']}}</td>
                    <td>{{$user['spec']}}</td>
                    <td>{{$user['sex']}}</td> 
                    <td>{{$user['nation']}}</td>
                    <?php $us=\Modules\User\Entities\User::where('id',$user['user_id'])->first(); ?>
                    <td>{{ $us ? $us['first_name'] .' '. $us['last_name'] : ''}}</td>
                    <td>
                        @if(!$user['status'] ||$user['status'] == '1')
                        @if($user['status'] == '1')
                        {{$lang == 'en' ?'Accept' :'موافق'}}
                        @endif
                        @if(!$user['status'] || $user['status'] == '2')
                        <a class="btn btn-primary" href="/admin/brandusers/accept/{{$user['id']}}" >{{$lang == 'en' ?'Accept' :'موافق'}}</a>
                        @endif
                        @endif
                    </td>
                    <td>
                        @if(!$user['status'] || $user['status'] != '1')
                        @if($user['status'] == '2')
                        {{$lang == 'en' ?'Not Accept' :'غير موافق'}}
                        @endif
                        @if(!$user['status'] || $user['status'] == '1')
                        <a class="btn btn-primary" href="/admin/brandusers/notaccept/{{$user['id']}}" >{{$lang == 'en' ?'Not Accept' :'غير موافق'}}</a>
                        @endif
                        @endif
                    </td>
                    <td><a class="btn btn-primary" href="/admin/brandusers/deletes/{{$user['id']}}" >{{$lang == 'en' ?'Delete' :'حذف'}}</a></td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>
@push('scripts')
<script>
    $(document).ready(function () {
        $('#exampleftp').DataTable();
    });

</script>
@endpush
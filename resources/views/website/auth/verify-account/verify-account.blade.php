@extends('website.layout')

@section('title', 'Verify Account')

@section('content')
<section class="flex-grow-1 m-0 py-5 d-flex align-items-center bg-light">
    <div class="container">
        <div class="card col-sm-14 col-md-10 col-lg-9 col-xl-7 mx-auto py-3">
            <h2 class="text-left mb-3">تم ارسال البريد الإلكتروني</h2>
            <p class="text-muted mb-3">يرجى اتباع التعليمات الواردة في البريد الإلكتروني لإعادة تعيين كلمة المرور الخاصة
                بك. إذا لم تتلق بريدًا إلكترونيًا ، فتحقق من صندوق البريد .العشوائي</p>

            <div class="text-center">
                <p class="text-muted">تم الإرسال لـ</p>
                <h4 class="mb-2">Amer@sharinggroup.co</h4>
                <p class="text-muted">غير قادر على العثور على البريد الإلكتروني؟</p>
                <a href="#" class="gray-link" data-toggle="modal" data-target="#resend-code-modal"><u>إعادة إرسال
                        البريد</u></a>
            </div>

            <form class="validated-form mt-5">
                <div class="form-group floating-input">
                    <input type="text" name="verify_code" id="verify-code" class="form-control">
                    <label for="verify-code">Verification code<span>*</span></label>
                </div>


                <div class="mt-1 d-flex justify-content-center">
                    <a href="{{ route('register') }}" class="btn btn-outline-black rounded col col-sm-7 m-1">
                        رجوع
                    </a>
                    <button type="submit" class="btn btn-black rounded col col-sm-7 m-1">
                        تاكيد
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- resend-code Modal -->
<div class="modal fade" id="resend-code-modal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-3">
                <h3 class="text-left my-3">تحقق من بريدك الوارد</h3>
                <p class="text-muted mb-4">.تم إرسال بريد إلكتروني للتحقق إلى عنوان بريدك الإلكتروني. إذا كنت لا تزال
                    غير قادر على العثور على رسالة التحقق في بريدك الوارد، فتحقق .من بريد الغير هام الخاص بك</p>

                <div class="text-center">
                    <button class="btn btn-outline-black rounded px-5" data-dismiss="modal">
                        حسناً
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end resend-code Modal -->
@endsection

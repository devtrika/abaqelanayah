// import store to update it after adding to cart
import store from "../store";

// import jquery-validate plugin
import "./vendors/jquery-validate.min";

// import validation messages
import arValidationMessages from "./validation-messages/ar";
import enValidationMessages from "./validation-messages/en";

window.addEventListener("load", () => {
    // floating label
    document.querySelectorAll(".floating-input input, .floating-input select, .floating-input textarea").forEach(input => {
        input.value ? input.classList.add("active") : '';
        input.addEventListener("blur", function () {
            this.value ? this.classList.add("active") : this.classList.remove("active");
        });
    });

    // datepicker
    var rtlMode = document.querySelector("body").classList.contains("rtl");
    var elem = document.querySelector('#birthday');
    if(elem) {
        if(rtlMode) {
            Datepicker.locales.ar = {
                days: ["الأحد", "الاثنين", "الثلاثاء", "الأربعاء", "الخميس", "الجمعة", "السبت", "الأحد"],
                daysShort: ["أحد", "اثنين", "ثلاثاء", "أربعاء", "خميس", "جمعة", "سبت", "أحد"],
                daysMin: ["ح", "ن", "ث", "ع", "خ", "ج", "س", "ح"],
                months: ["يناير", "فبراير", "مارس", "أبريل", "مايو", "يونيو", "يوليو", "أغسطس", "سبتمبر", "أكتوبر", "نوفمبر", "ديسمبر"],
                monthsShort: ["يناير", "فبراير", "مارس", "أبريل", "مايو", "يونيو", "يوليو", "أغسطس", "سبتمبر", "أكتوبر", "نوفمبر", "ديسمبر"],
                today: "هذا اليوم",
                rtl: true
            };
        }

        var datepicker = new Datepicker(elem, {
            language: rtlMode ? "ar" : "en"
        });
    }

    // print bill and order
    let printBillBtn = document.getElementById("print-bill-btn");
    if(printBillBtn) {
        printBillBtn.addEventListener("click", function() {
            document.body.classList.remove("print-order");
            window.print();
        });
    }

    let printOrderBtn = document.getElementById("print-order-btn");
    if(printOrderBtn) {
        printOrderBtn.addEventListener("click", function() {
            document.body.classList.add("print-order");
            window.print();
        });
    }


    // payment iframe height => fit content
    $('#payment-modal').on('shown.bs.modal', function (event) {
        var iFrame = document.getElementById('payment-iframe');
        iFrame.style.height = iFrame.contentWindow.document.body.scrollHeight + 'px';
    });

});


$(document).ready(function () {
    // partners slider
    $('.partners-slider').slick({
        rtl: window.FleetCart.rtl,
        arrows: true,
        prevArrow: '<button class="slick-prev" aria-label="Previous" type="button">Previous</button>',
        nextArrow: '<button class="slick-next" aria-label="Next" type="button">Next</button>',
        dots: true,
        slidesToShow: 3,
        slidesToScroll: 3,
        responsive: [
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 2,
                dots: true
            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        }]
    });
    let isAuthUser = window.FleetCart.isAuthUser;
    // add to cart function for bundles
    function AddToCart(id) {
        $.ajax({
            method: 'POST',
            url: route('cart.items.store', { product_id: id, qty: 1 }),
        }).then((cart) => {
            // window.location.href = "/cart";
            //location.reload();
            store.updateCart(cart);
            $('.header-cart').trigger('click');
        }).catch((xhr) => {
            // debugger;
            this.$notify(xhr.responseJSON.message);
        }).always(() => {
            this.addingToCart = false;
        });
    }

    $(".buy-bundle-btn").on("click", function() {
        AddToCart($(this).data("id"));
//        isAuthUser ? AddToCart($(this).data("id")) : $("#sign-in-alert-modal").modal("show");
    });

    $(".know-more-link").on("click", function(e) {
//        if(!isAuthUser) {
//            e.preventDefault();
//            $("#sign-in-alert-modal").modal("show");
//        }
    });

    /*------------------------------------
    form validation
     ------------------------------------- */
    var validationMessages = $("body").hasClass("rtl") ? arValidationMessages : enValidationMessages;
    var validatedForm = $(".validated-form");

    var validatedForm = validatedForm.validate({
        errorClass: "error-feedback",
        rules: {
            full_name: {
                required: true,
                lettersAndNumbersOnly: true
            }, name: {
                required: true,
                lettersAndNumbersOnly: true
            },
            first_name: {
                required: true,
                lettersAndNumbersOnly: true
            },
            last_name: {
                required: true,
                lettersAndNumbersOnly: true
            },
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 8,
                passwordRules: true
            },
            password_confirmation: {
                required: true,
                equalTo: "#password"
            },
            phone_number: {
                required: true,
                numbersOnly: true,
                minlength: 8
            },
            phone: {
                required: true,
                numbersOnly: true,
                minlength: 8
            },
            students_number: {
                required: true,
                numbersOnly: true
            },
            devices_number: {
                required: true,
            },
            city: "required",
            region: "required",
            street: {
                required: true,
                lettersAndNumbersOnly: true
            },
//            avenue: {
//                required: true,
//                lettersAndNumbersOnly: true
//            },
            building: {
                required: true,
                lettersAndNumbersOnly: true
            },
//            floor: {
//                required: true,
//                lettersAndNumbersOnly: true
//            },
            block: {
                required: true,
                lettersAndNumbersOnly: true
            },
            brand_id: "required",
            nums: "required",
           birthday: {
               required: true,
               date: true,
               lessThanToday: true
           }
        },
        messages: validationMessages
    });

    // custom validate for password (accept at least one uppercase letter, one lowercase letter and one number)
    $.validator.methods.passwordRules = function (value, element) {
        return this.optional(element) || /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d, \W+/g\d]{8,}$/.test(value);
    }

    // custom validate for date (should be less than today's date)
    $.validator.methods.lessThanToday = function (value, element) {
        return this.optional(element) || new Date(value) < new Date().setHours(0,0,0,0);
    }

    // custome validate that accept only numbers and letters
    $.validator.methods.lettersAndNumbersOnly = function (value, element) {
        return this.optional(element) || /^[a-z,٠-٩," ", A-Z, \u0600-\u06FF, 0-9]+$/i.test(value);
    }

    // // custome validate that accept only numbers and letters
    $.validator.methods.numbersOnly = function (value, element) {
        return this.optional(element) || /^[٠-٩, 0-9]+$/i.test(value);
    }

    // remove white spaces for email
    $("input[name=email]").on("keyup", function() {
        $(this).val($(this).val().trim());
    });



    // submit login form
    $("#login-form").on("submit", function (e) {
        e.preventDefault();
        if ($(this).valid()) {
            $(this).find("button[type=submit]").addClass("btn-loading");
            $("#login-form")[0].submit();
        }
    });


    // submit login form
    $("#registerform").on("submit", function (e) {
        debugger
        e.preventDefault();
        if ($(this).valid()) {
            $(this).find("button[type=submit]").addClass("btn-loading");
            $("#registerform")[0].submit();
        }
    });

     $("#registerpartner").on("submit", function (e) {
        debugger
        e.preventDefault();
        if ($(this).valid()) {
            $(this).find("button[type=submit]").addClass("btn-loading");
            $("#registerpartner")[0].submit();
        }
    });
    $("#partnerform").on("submit", function (e) {
        debugger
        e.preventDefault();
        if ($(this).valid()) {
            $(this).find("button[type=submit]").addClass("btn-loading");
            $("#partnerform")[0].submit();
        }
    });

});

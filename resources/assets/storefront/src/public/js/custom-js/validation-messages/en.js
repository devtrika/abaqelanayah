export default {
    full_name: {
        required: "This field is required",
        lettersAndNumbersOnly: "This field accept only letters and numbers"
    },
    first_name: {
        required: "This field is required",
        lettersAndNumbersOnly: "This field accept only letters and numbers"
    },
    last_name: {
        required: "This field is required",
        lettersAndNumbersOnly: "This field accept only letters and numbers"
    },
    email: {
        required: "This field is required",
        email: "Please enter a valid email address"
    },
    password: {
        required: "This field is required",
        minlength: "Your password must be at least 8 characters",
        passwordRules: "Password must be contains at least one uppercase letter, one lowercase letter and one number"
    },
    password_confirmation: {
        required: "This field is required",
        equalTo: "Please enter the same password as above"
    },
    phone_number: {
        required: "This field is required",
        number: "This field must contain numbers only",
        minlength: "Phone Number must be at least 8 numbers",
    },students_number: {
        required: "This field is required",
        number: "This field must contain numbers only",
    },devices_number: {
        required: "This field is required",
        number: "This field must contain numbers only",
    },
    phone: {
        required: "This field is required",
        number: "This field must contain numbers only",
        minlength: "Phone Number must be at least 8 numbers",
    },
    city: "This field is required",
    region: "This field is required",
    street: {
        required: "This field is required",
        lettersAndNumbersOnly: "This field accept only letters and numbers"
    },
    avenue: {
        required: "This field is required",
        lettersAndNumbersOnly: "This field accept only letters and numbers"
    },
    building: {
        required: "This field is required",
        lettersAndNumbersOnly: "This field accept only letters and numbers"
    },
    floor: {
        required: "This field is required",
        lettersAndNumbersOnly: "This field accept only letters and numbers"
    },
    block: {
        required: "This field is required",
        lettersAndNumbersOnly: "This field accept only letters and numbers"
    },
    brand_id: "This field is required",
    nums: "This field is required",
    birthday: {
        required: "This field is required",
        date: "Please Enter a valid date",
        lessThanToday: "The date should be less than today",
    }
};
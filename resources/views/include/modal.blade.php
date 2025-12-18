<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

<style>
    ul li {
        font-size: 16px;
        line-height: 22px
    }


    .btn-live {
        background: #fff !important;
        border: 1px solid transparent !important;
        border-radius: 7px !important;
        color: #1f365c !important;
        font-family: Roboto, sans-serif;
        font-size: 14px !important;
        font-weight: 400;
        padding: 5px 30px !important
    }

    .btn-live:hover {
        background: #b12228 !important;
        border-color: transparent !important;
        color: #fff !important
    }

    .btn:focus {
        box-shadow: none
    }

    .m-t-5 {
        margin-top: 5px !important
    }

    .m-t-10 {
        margin-top: 10px !important
    }

    .m-t-20 {
        margin-top: 20px !important
    }

    .m-t-30 {
        margin-top: 30px !important
    }

    .fixed-top,
    .fixed-top .header .navbar .navbar-nav .nav-link,
    .header .navbar.fixed-top .navbar-nav .nav-link {
        color: #fff !important
    }

    img,
    svg {
        vertical-align: middle
    }

    label {
        display: inline-block
    }

    button {
        border-radius: 0
    }

    button:focus:not(:focus-visible) {
        outline: 0
    }

    button,
    input,
    select,
    textarea {
        font-family: inherit;
        font-size: inherit;
        line-height: inherit;
        margin: 0
    }

    button,
    select {
        text-transform: none
    }

    [role=button] {
        cursor: pointer
    }

    select {
        word-wrap: normal
    }

    select:disabled {
        opacity: 1
    }

    [type=button],
    [type=reset],
    [type=submit],
    button {
        -webkit-appearance: button
    }

    [type=button]:not(:disabled),
    [type=reset]:not(:disabled),
    [type=submit]:not(:disabled),
    button:not(:disabled) {
        cursor: pointer
    }

    ::-moz-focus-inner {
        border-style: none;
        padding: 0
    }

    textarea {
        resize: vertical
    }

    ::-webkit-datetime-edit-day-field,
    ::-webkit-datetime-edit-fields-wrapper,
    ::-webkit-datetime-edit-hour-field,
    ::-webkit-datetime-edit-minute,
    ::-webkit-datetime-edit-month-field,
    ::-webkit-datetime-edit-text,
    ::-webkit-datetime-edit-year-field {
        padding: 0
    }

    ::-webkit-inner-spin-button {
        height: auto
    }

    ::-webkit-search-decoration {
        -webkit-appearance: none
    }

    ::-webkit-color-swatch-wrapper {
        padding: 0
    }

    ::file-selector-button {
        font: inherit
    }

    ::-webkit-file-upload-button {
        -webkit-appearance: button;
        font: inherit
    }

    .img-fluid {
        height: auto;
        max-width: 100%
    }

    .container {
        margin-left: auto;
        margin-right: auto;
        padding-left: var(--bs-gutter-x, .75rem);
        padding-right: var(--bs-gutter-x, .75rem);
        width: 100%
    }

    @media (min-width:576px) {
        .container {
            max-width: 540px
        }
    }

    @media (min-width:768px) {
        .container {
            max-width: 720px
        }
    }

    @media (min-width:992px) {
        .container {
            max-width: 960px
        }
    }

    @media (min-width:1200px) {
        .container {
            max-width: 1140px
        }
    }

    @media (min-width:1400px) {
        .container {
            max-width: 1320px
        }
    }

    .row {
        --bs-gutter-x: 1.5rem;
        --bs-gutter-y: 0;
        display: flex;
        flex-wrap: wrap;
        margin-left: calc(var(--bs-gutter-x)*-.5);
        margin-right: calc(var(--bs-gutter-x)*-.5);
        margin-top: calc(var(--bs-gutter-y)*-1)
    }

    .row>* {
        flex-shrink: 0;
        margin-top: var(--bs-gutter-y);
        max-width: 100%;
        padding-left: calc(var(--bs-gutter-x)*.5);
        padding-right: calc(var(--bs-gutter-x)*.5);
        width: 100%
    }

    .col-6 {
        flex: 0 0 auto;
        width: 50%
    }

    .col-12 {
        flex: 0 0 auto;
        width: 100%
    }

    @media (min-width:576px) {
        .col-sm-6 {
            flex: 0 0 auto;
            width: 50%
        }

        .col-sm-12 {
            flex: 0 0 auto;
            width: 100%
        }
    }

    @media (min-width:768px) {
        .col-md-1 {
            flex: 0 0 auto;
            width: 8.33333333%
        }

        .col-md-3 {
            flex: 0 0 auto;
            width: 25%
        }

        .col-md-4 {
            flex: 0 0 auto;
            width: 33.33333333%
        }

        .col-md-5 {
            flex: 0 0 auto;
            width: 41.66666667%
        }

        .col-md-6 {
            flex: 0 0 auto;
            width: 50%
        }

        .col-md-8 {
            flex: 0 0 auto;
            width: 66.66666667%
        }

        .col-md-9 {
            flex: 0 0 auto;
            width: 75%
        }

        .col-md-12 {
            flex: 0 0 auto;
            width: 100%
        }
    }

    @media (min-width:992px) {
        .col-lg-3 {
            flex: 0 0 auto;
            width: 25%
        }

        .col-lg-4 {
            flex: 0 0 auto;
            width: 33.33333333%
        }

        .col-lg-6 {
            flex: 0 0 auto;
            width: 50%
        }

        .col-lg-8 {
            flex: 0 0 auto;
            width: 66.66666667%
        }

        .col-lg-12 {
            flex: 0 0 auto;
            width: 100%
        }
    }

    @media (min-width:1200px) {
        .col-xl-3 {
            flex: 0 0 auto;
            width: 25%
        }

        .col-xl-6 {
            flex: 0 0 auto;
            width: 50%
        }

        .col-xl-12 {
            flex: 0 0 auto;
            width: 100%
        }
    }

    .form-control {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-clip: padding-box;
        background-color: #fff;
        border: 1px solid #ced4da;
        border-radius: .25rem;
        color: #212529;
        display: block;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        padding: .375rem .75rem;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        width: 100%
    }

    @media (prefers-reduced-motion:reduce) {
        .form-control {
            transition: none
        }
    }

    .form-control[type=file] {
        overflow: hidden
    }

    .form-control[type=file]:not(:disabled):not([readonly]) {
        cursor: pointer
    }

    .form-control:focus {
        background-color: #fff;
        border-color: #86b7fe;
        box-shadow: 0 0 0 .25rem rgba(13, 110, 253, .25);
        color: #212529;
        outline: 0
    }

    .form-control::-webkit-date-and-time-value {
        height: 1.5em
    }

    .form-control::-moz-placeholder {
        color: #6c757d;
        opacity: 1
    }

    .form-control::placeholder {
        color: #6c757d;
        opacity: 1
    }

    .form-control:disabled {
        background-color: #e9ecef;
        opacity: 1
    }

    .form-control::file-selector-button {
        -webkit-margin-end: .75rem;
        background-color: #e9ecef;
        border: 0 solid;
        border-color: inherit;
        border-inline-end-width: 1px;
        border-radius: 0;
        color: #212529;
        margin: -.375rem -.75rem;
        margin-inline-end: .75rem;
        padding: .375rem .75rem;
        pointer-events: none;
        transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out
    }

    @media (prefers-reduced-motion:reduce) {
        .form-control::-webkit-file-upload-button {
            -webkit-transition: none;
            transition: none
        }

        .form-control::file-selector-button {
            transition: none
        }
    }

    .form-control:hover:not(:disabled):not([readonly])::file-selector-button {
        background-color: #dde0e3
    }

    .form-control::-webkit-file-upload-button {
        -webkit-margin-end: .75rem;
        background-color: #e9ecef;
        border: 0 solid;
        border-color: inherit;
        border-inline-end-width: 1px;
        border-radius: 0;
        color: #212529;
        margin: -.375rem -.75rem;
        margin-inline-end: .75rem;
        padding: .375rem .75rem;
        pointer-events: none;
        -webkit-transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out
    }

    @media (prefers-reduced-motion:reduce) {
        .form-control::-webkit-file-upload-button {
            -webkit-transition: none;
            transition: none
        }
    }

    .form-control:hover:not(:disabled):not([readonly])::-webkit-file-upload-button {
        background-color: #dde0e3
    }

    textarea.form-control {
        min-height: calc(1.5em + .75rem + 2px)
    }

    .form-select {
        -moz-padding-start: calc(.75rem - 3px);
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-color: #fff;
        background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3E%3C/svg%3E");
        background-position: right .75rem center;
        background-repeat: no-repeat;
        background-size: 16px 12px;
        border: 1px solid #ced4da;
        border-radius: .25rem;
        color: #212529;
        display: block;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        padding: .375rem 2.25rem .375rem .75rem;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        width: 100%
    }

    @media (prefers-reduced-motion:reduce) {
        .form-select {
            transition: none
        }
    }

    .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .25rem rgba(13, 110, 253, .25);
        outline: 0
    }

    .form-select[multiple],
    .form-select[size]:not([size="1"]) {
        background-image: none;
        padding-right: .75rem
    }

    .form-select:disabled {
        background-color: #e9ecef
    }

    .form-select:-moz-focusring {
        color: transparent;
        text-shadow: 0 0 0 #212529
    }

    .form-check {
        display: block;
        margin-bottom: .125rem;
        min-height: 1.5rem;
        padding-left: 1.5em
    }

    .form-check .form-check-input {
        float: left;
        margin-left: -1.5em
    }

    .form-check-input {
        color-adjust: exact;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-color: #fff;
        background-position: 50%;
        background-repeat: no-repeat;
        background-size: contain;
        border: 1px solid rgba(0, 0, 0, .25);
        height: 1em;
        margin-top: .25em;
        -webkit-print-color-adjust: exact;
        vertical-align: top;
        width: 1em
    }

    .form-check-input[type=checkbox] {
        border-radius: .25em
    }

    .form-check-input[type=radio] {
        border-radius: 50%
    }

    .form-check-input:active {
        filter: brightness(90%)
    }

    .form-check-input:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .25rem rgba(13, 110, 253, .25);
        outline: 0
    }

    .form-check-input:checked {
        background-color: #0d6efd;
        border-color: #0d6efd
    }

    .form-check-input:checked[type=checkbox] {
        background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3E%3Cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3E%3C/svg%3E")
    }

    .form-check-input:checked[type=radio] {
        background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3E%3Ccircle r='2' fill='%23fff'/%3E%3C/svg%3E")
    }

    .form-check-input[type=checkbox]:indeterminate {
        background-color: #0d6efd;
        background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3E%3Cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M6 10h8'/%3E%3C/svg%3E");
        border-color: #0d6efd
    }

    .form-check-input:disabled {
        filter: none;
        opacity: .5;
        pointer-events: none
    }

    .form-check-input:disabled~.form-check-label,
    .form-check-input[disabled]~.form-check-label {
        opacity: .5
    }

    .input-group {
        align-items: stretch;
        display: flex;
        flex-wrap: wrap;
        position: relative;
        width: 100%
    }

    .input-group>.form-control,
    .input-group>.form-select {
        flex: 1 1 auto;
        min-width: 0;
        position: relative;
        width: 1%
    }

    .input-group>.form-control:focus,
    .input-group>.form-select:focus {
        z-index: 3
    }

    .input-group .btn {
        position: relative;
        z-index: 2
    }

    .input-group .btn:focus {
        z-index: 3
    }

    .input-group-text {
        align-items: center;
        background-color: #e9ecef;
        border: 1px solid #ced4da;
        border-radius: .25rem;
        color: #212529;
        display: flex;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        padding: .375rem .75rem;
        text-align: center;
        white-space: nowrap
    }

    .input-group:not(.has-validation)>.dropdown-toggle:nth-last-child(n+3),
    .input-group:not(.has-validation)>:not(:last-child):not(.dropdown-toggle):not(.dropdown-menu) {
        border-bottom-right-radius: 0;
        border-top-right-radius: 0
    }

    .input-group>:not(:first-child):not(.dropdown-menu):not(.valid-tooltip):not(.valid-feedback):not(.invalid-tooltip):not(.invalid-feedback) {
        border-bottom-left-radius: 0;
        border-top-left-radius: 0;
        margin-left: -1px
    }

    .btn {
        background-color: transparent;
        border: 1px solid transparent;
        border-radius: .25rem;
        color: #212529;
        cursor: pointer;
        display: inline-block;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        padding: .375rem .75rem;
        text-align: center;
        text-decoration: none;
        transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
        vertical-align: middle
    }

    @media (prefers-reduced-motion:reduce) {
        .btn {
            transition: none
        }
    }

    .btn:hover {
        color: #212529
    }

    .btn:focus {
        box-shadow: 0 0 0 .25rem rgba(13, 110, 253, .25);
        outline: 0
    }

    .btn.disabled,
    .btn:disabled {
        opacity: .65;
        pointer-events: none
    }

    .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #fff
    }

    .btn-primary:focus,
    .btn-primary:hover {
        background-color: #0b5ed7;
        border-color: #0a58ca;
        color: #fff
    }

    .btn-primary:focus {
        box-shadow: 0 0 0 .25rem rgba(49, 132, 253, .5)
    }

    .btn-primary:active {
        background-color: #0a58ca;
        border-color: #0a53be;
        color: #fff
    }

    .btn-primary:active:focus {
        box-shadow: 0 0 0 .25rem rgba(49, 132, 253, .5)
    }

    .btn-primary.disabled,
    .btn-primary:disabled {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #fff
    }

    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
        color: #fff
    }

    .btn-danger:focus,
    .btn-danger:hover {
        background-color: #bb2d3b;
        border-color: #b02a37;
        color: #fff
    }

    .btn-danger:focus {
        box-shadow: 0 0 0 .25rem rgba(225, 83, 97, .5)
    }

    .btn-danger:active {
        background-color: #b02a37;
        border-color: #a52834;
        color: #fff
    }

    .btn-danger:active:focus {
        box-shadow: 0 0 0 .25rem rgba(225, 83, 97, .5)
    }

    .btn-danger.disabled,
    .btn-danger:disabled {
        background-color: #dc3545;
        border-color: #dc3545;
        color: #fff
    }

    .btn-sm {
        border-radius: .2rem;
        font-size: .875rem;
        padding: .25rem .5rem
    }

    .collapse:not(.show) {
        display: none
    }

    .dropdown {
        position: relative
    }

    .dropdown-toggle {
        white-space: nowrap
    }

    .dropdown-toggle:after {
        border-bottom: 0;
        border-left: .3em solid transparent;
        border-right: .3em solid transparent;
        border-top: .3em solid;
        content: "";
        display: inline-block;
        margin-left: .255em;
        vertical-align: .255em
    }

    .dropdown-toggle:empty:after {
        margin-left: 0
    }

    .dropdown-menu {
        background-clip: padding-box;
        background-color: #fff;
        border: 1px solid rgba(0, 0, 0, .15);
        border-radius: .25rem;
        color: #212529;
        display: none;
        font-size: 1rem;
        list-style: none;
        margin: 0;
        min-width: 10rem;
        padding: .5rem 0;
        position: absolute;
        text-align: left;
        z-index: 1000
    }

    .dropdown-item {
        background-color: transparent;
        border: 0;
        clear: both;
        color: #212529;
        display: block;
        font-weight: 400;
        padding: .25rem 1rem;
        text-align: inherit;
        text-decoration: none;
        white-space: nowrap;
        width: 100%
    }

    .dropdown-item:focus,
    .dropdown-item:hover {
        background-color: #e9ecef;
        color: #1e2125
    }

    .dropdown-item:active {
        background-color: #0d6efd;
        color: #fff;
        text-decoration: none
    }

    .dropdown-item.disabled,
    .dropdown-item:disabled {
        background-color: transparent;
        color: #adb5bd;
        pointer-events: none
    }


    .card {
        word-wrap: break-word;
        background-clip: border-box;
        background-color: #e8e3e0;
        border: 1px solid rgba(0, 0, 0, .125);
        border-radius: .25rem;
        display: flex;
        flex-direction: column;
        min-width: 0;
        position: relative
    }

    .card>hr {
        margin-left: 0;
        margin-right: 0
    }

    .card-body {
        flex: 1 1 auto;
        padding: 1rem
    }

    .card-title {
        margin-bottom: .5rem
    }

    .badge {
        border-radius: .25rem;
        color: #fff;
        display: inline-block;
        font-size: .75em;
        font-weight: 700;
        line-height: 1;
        padding: .35em .65em;
        text-align: center;
        vertical-align: baseline;
        white-space: nowrap
    }

    .badge:empty {
        display: none
    }

    .btn .badge {
        position: relative;
        top: -1px
    }

    @-webkit-keyframes spinner-border {
        to {
            transform: rotate(1turn)
        }
    }

    @keyframes spinner-border {
        to {
            transform: rotate(1turn)
        }
    }

    .spinner-border {
        -webkit-animation: spinner-border .75s linear infinite;
        animation: spinner-border .75s linear infinite;
        border: .25em solid;
        border-radius: 50%;
        border-right: .25em solid transparent;
        display: inline-block;
        height: 2rem;
        vertical-align: -.125em;
        width: 2rem
    }

    @media (prefers-reduced-motion:reduce) {
        .spinner-border {
            -webkit-animation-duration: 1.5s;
            animation-duration: 1.5s
        }
    }

    .placeholder {
        background-color: currentColor;
        cursor: wait;
        display: inline-block;
        min-height: 1em;
        opacity: .5;
        vertical-align: middle
    }

    .placeholder.btn:before {
        content: "";
        display: inline-block
    }

    section.order .h4 {
        font-size: 23px !important;
        font-weight: 900 !important;
        color: var(--color-primary) !important;
    }

    section.order p {
        font-size: 14px !important
    }

    section.order .step-one {
        border-bottom: 1px solid rgba(51, 51, 51, .2);
        padding: 30px 0
    }

    section.order .step-one .form-check {
        background: #f4f5f7;
        border: 1px solid rgba(51, 51, 51, .2);
        margin: 10px 0;
        padding-left: 0;
        padding-right: 10px
    }

    section.order .step-one .form-check img {
        width: 100px
    }

    section.order .step-one .form-check label {
        display: block
    }

    section.order .step-one .form-check label .h5 {
        font-family: Roboto !important;
        font-size: 16px;
        font-weight: 600 !important
    }

    section.order .step-one .form-check label button {
        background: transparent;
        border: 0;
        font-size: 18px;
        height: 50PX;
        line-height: 2;
        overflow: hidden;
        position: relative;
        width: 90%;
        z-index: 0
    }

    section.order .step-one .form-check label button .form-check-input {
        background: transparent;
        border-color: #264c8a;
        border-radius: 5px !important;
        box-shadow: none !important;
        cursor: pointer;
        height: 40px;
        left: 0;
        margin: 0;
        position: absolute;
        width: 100%
    }

    section.order .step-one .form-check label button .form-check-input:checked {
        background: #b12228 !important;
        z-index: -1
    }

    section.order .step-one .form-check label button .form-check-input:checked:before {
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        left: 0;
        line-height: 2.4;
        position: absolute;
        right: 0;
        text-align: center;
        top: 0
    }

    section.order .step-one .form-check.other-badge {
        align-items: center;
        display: grid;
        height: 88%;
        text-align: center
    }

    section.order .step-one .form-check:hover {
        box-shadow: 0 0 5px 0 rgba(0, 0, 0, .301)
    }

    section.order .setp-two {
        padding: 30px 0
    }

    section.order .setp-two p {
        font-size: 14px !important;
        line-height: 1.3
    }

    section.order .setp-two .form-check {
        background: #f4f5f7;
        margin: 13px 0;
        padding: 10px;
        position: relative
    }

    section.order .setp-two .form-check .form-check-input {
        background: transparent;
        border: 2px solid transparent;
        border-radius: 0;
        box-shadow: none !important;
        cursor: pointer;
        height: 100%;
        left: 0;
        margin: 0 auto;
        position: absolute;
        right: 0;
        top: 0;
        width: 100%
    }

    section.order .setp-two .form-check .form-check-input:checked {
        border-color: #264c8a
    }

    section.order .setp-two .form-check .form-check-input:checked:before {
        background: var(--color-secondary);
        bottom: 0;
        content: "";
        height: 30px;
        position: absolute;
        right: 0;
        width: 30px
    }

    section.order .setp-two .form-check .form-check-input:checked:after {
        background: url(public/images/icons/check.webp) no-repeat;
        bottom: 0;
        content: "";
        height: 20px;
        position: absolute;
        right: 0;
        width: 20px
    }

    section.order .setp-two .e-coverage img {
        width: 80px
    }

    section.order .setp-two .e-coverage p {
        margin-bottom: 0 !important
    }

    section.order .setp-two .e-coverage .h5 {
        font-family: Roboto !important;
        font-size: 16px;
        font-weight: 600 !important
    }

    section.order .setp-two .quantity {
        background: #f4f5f7;
        padding: 20px 10px
    }

    section.order .setp-two .quantity .col-md-4 {
        margin: 5px 0
    }

    section.order .setp-two .quantity .h6 {
        color: #1b4e70;
        font-weight: 700;
        margin: 0
    }

    section.order .setp-two .quantity label {
        color: #1b4e70;
        cursor: pointer
    }

    section.order .setp-two .quantity .form-check-input {
        border: 2px solid #193038;
        border-radius: 5px;
        box-shadow: none !important;
        cursor: pointer;
        height: 30px;
        left: 0;
        margin: 5px;
        position: relative;
        right: 0;
        top: 0;
        width: 30px
    }
    .order-btn {
        background: linear-gradient(251deg, var(--color-primary), var(--color-secondary));
        border-radius: 0.5rem;
        font-size: 16px;
        padding: 9px 40px;
        border: 2px solid #ffffff;
    }
    .order-btn:hover {
        background: white;
        border: 2px solid var(--color-primary) !important;
        color: var(--color-primary) !important;
    }
    section.order .setp-two .quantity .form-check-input:checked {
        background: var(--color-secondary);
    }

    section.order .setp-two .quantity .form-check-input:checked:after {
        background: url(public/images/icons/check.webp) no-repeat;
        bottom: 0;
        content: "";
        height: 18px;
        position: absolute;
        right: 0;
        width: 20px
    }

    section.order .setp-two .backing img {
        display: block;
        margin: 0 auto 10px;
        width: 180px
    }

    section.order .setp-two .backing .h5 {
        font-family: Roboto !important;
        font-size: 16px !important;
        font-weight: 600 !important;
        min-height: 20px
    }

    section.order .setp-two .backing p {
        height: 60px
    }

    section.order .setp-two .artwork label {
        margin-bottom: 5px
    }

    section.order .setp-two .artwork input,
    section.order .setp-two .artwork textarea {
        border-color: #4d5057;
        box-shadow: none !important;
        margin: 0
    }

    section.order .setp-two .artwork textarea {
        height: 70px;
        resize: none
    }

    section.order .setp-two .artwork .form-control[type=file] {
        border: 2px dashed;
        position: relative
    }

    section.order .setp-two .artwork .form-control[type=file]:after {
        background: #fff;
        color: #707070;
        /*content: "Select or Drop Your File";*/
        height: 40px;
        left: 0;
        padding: 5px 40px;
        position: absolute;
        top: 0;
        width: 100%
    }

    section.order .setp-two .artwork .form-control[type=file]:before {
        align-items: center;
        background: #e9ecef;
        bottom: 0;
        color: #333;
        content: "+";
        display: flex;
        font-size: 24px;
        font-weight: 700;
        justify-content: center;
        padding: 0 0 7px;
        position: absolute;
        top: 0;
        width: 100px;
        z-index: 2
    }

    section.order .setp-two .artwork .upload-art-work .form-control[type=file] {
        border: 2px dashed;
        padding: 6px 0;
        position: relative
    }

    section.order .setp-two .artwork .upload-art-work .form-control[type=file]:after {
        background: #fff;
        color: #707070;
        /*content: "Select or drag file";*/
        height: 100%;
        left: 0;
        padding: 6px 40px;
        position: absolute;
        top: 0;
        width: 100%
    }

    section.order .setp-two .artwork .upload-art-work .form-control[type=file]:before {
        align-items: center;
        background: #e9ecef;
        bottom: 0;
        color: #333;
        content: "+";
        display: flex;
        font-size: 24px;
        font-weight: 700;
        /*height: 25px;*/
        justify-content: center;
        /*left: 10px;*/
        /*margin: auto;*/
        padding: 0 0 7px;
        position: absolute;
        top: 0;
        width: 100px;
        z-index: 2
    }

    section.order .setp-two .artwork .form-check-input[type=checkbox] {
        border-color: #b12228 !important;
        cursor: pointer
    }

    section.order .setp-two .artwork .form-check-input[type=checkbox]:checked {
        background-color: #b12228;
        border-color: #264c8a !important
    }

    .file-names {
        margin-top: 10px;
        font-size: 14px;
        color: #333;
    }

    section.order .setp-two .artwork li {
        font-size: 14px;
        margin-bottom: 10px
    }

    section.order .setp-two .artwork li::marker {
        color: #264c8a
    }

    section.order .setp-two .lead-time .form-check {
        padding-bottom: 40px !important;
        border: 1px solid #dfdfdf;
    }

    section.order .setp-two .lead-time .form-check button {
        background: var(--color-primary);
        border: 0;
        border-radius: 5px;
        color: #fff;
        font-size: 20px;
        font-weight: 500;
        padding: 6px 0;
        width: 100%
    }

    section.order .setp-two .lead-time .form-check p {
        font-size: 16px !important;
        height: auto
    }

    section.order .setp-two .lead-time .form-check label {
        display: block
    }

    section.order .setp-two .lead-time .form-check .h4 {
        font-family: Roboto !important;
        font-size: 21px !important;
        font-weight: 600 !important
    }

    section.order .setp-two .lead-time .form-checkbox {
        display: flex;
        margin: 20px 0
    }

    section.order .setp-two .lead-time .form-checkbox label {
        cursor: pointer;
        font-size: 14px;
        font-weight: 400;
        margin-left: 10px;
        width: 95%
    }

    section.order .setp-two .lead-time .form-checkbox label a {
        color: #264c8a;
        font-weight: 600
    }

    section.order .setp-two .lead-time .form-checkbox .form-check-input {
        border: 2px solid #193038;
        box-shadow: none !important;
        cursor: pointer;
        height: 20px;
        width: 20px
    }

    section.order .setp-two .lead-time .form-checkbox .form-check-input:checked {
        background-color: #193038;
        border-color: #264c8a
    }

    section.order .setp-two .lead-time .btn-live {
        border-color: #264c8a !important;
        font-size: 16px !important;
        width: 100%
    }

    section.order .setp-two .order-summery {
       border: 2px solid var(--color-secondary);
        border-radius: 9px;
        padding: 30px 20px;
        position: -webkit-sticky;
        position: sticky;
        top: 30px;
    }

    section.order .setp-two .order-summery .h5 {
        color: #264c8a;
        font-family: Roboto !important;
        font-weight: 600 !important;
        margin: 0 0 20px
    }

    section.order .setp-two .order-summery .ord-process {
        display: block;
        font-size: 14px;
        margin: 5px 0 !important
    }

    section.order input,
    section.order select,
    section.order textarea {
        box-shadow: none !important
    }

    @media (max-width:768px) {
        section.order .setp-two .backing p {
            height: 40px
        }
    }

    @media (min-width:991px) {
        .e-coverage .col-md-8 {
            padding-left: 0
        }
    }

    @media (min-width:1200px) and (max-width:1399px) {
        section.order .setp-two .backing p {
            height: 80px
        }

        section.order .setp-two .form-check {
            padding: 10px 8px
        }
    }

    @media (max-width:576px) {
        .samples {
            text-align: center
        }

        .form-control {
            margin: 15px 0
        }

    }

    .bg-\[\#D52B1E\] {
    --tw-bg-opacity: 1;
    border-radius: 3rem;
    background-color: #f9ae41 !important;
    border: 2px solid #f8a540;
}
    .selectedPatch {
    border-color: #ef7e40; /* Tailwind blue-500 */
    background: linear-gradient(346deg, #15333d3d, #15333dd1);
  }
.border-transparent{
    border: 2px solid var(--color-primary);
    box-shadow: 3px 4px 8px 2px #77313f;
    background: #e8e3e0;
}
.swiper-button-prev{
    left: -4rem !important;
    background: var(--color-secondary);
    border-radius: 4rem;
    padding: 1.8rem;
    color: #ffffff !important;
}
.swiper-button-next{
    right:  -4rem !important;
    opacity: 1.35;
    background: var(--color-secondary);
    border-radius: 4rem;
    padding: 1.8rem;
    color: #ffffff !important;
}
.swiper-button-next:after, .swiper-button-prev:after{
   font-size: 21px !important;
   font-weight: 700;
}
.form-check label button {
    background: transparent;
    border: 0;
    font-size: 18px;
    height: 50PX;
    line-height: 2;
    overflow: hidden;
    position: relative;
    width: 90%;
    z-index: 0;
}
.form-check label button .form-check-input:checked {
    background: #193038 !important;
}
.form-check label button .form-check-input {
    background: transparent;
    border-color: #193038;
    border-radius: 5px !important;
    box-shadow: none !important;
    cursor: pointer;
    height: 40px;
    left: 0;
    margin: 0;
    position: absolute;
    width: 100%;
}

.btn_order input{
    margin-top: 0px !important;
}
.swiper{
    padding-top: 1.5rem !important;
    padding-bottom: 1.5rem !important;
}
.custom-radio-icon {
    position: absolute;
    left: 50%;
    bottom: 0;
    transform: translateX(-50%) translateY(50%);
    background: var(--color-secondary);
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex
;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
    pointer-events: none;
    transition: background 0.3s ease;
    opacity: 0;
}
.form-check-input:checked + .custom-radio-icon {
    opacity: 1;
}
@media (max-width: 767px) {
  .swiper-button-prev {
    top: 20rem !important;
    left: 6rem !important;
  }
  .swiper-button-next {
    top: 20rem !important;
    left: 12rem !important;
  }
}
hr {
    background-color: var(--color-secondary);
    border: 0;
    color: inherit;
    margin: 1rem 0;
    opacity: 1.25;
}
hr:not([size]) {
    height: 1px;
}
</style>


<div id="order-modal" tabindex="-1" aria-hidden="true" 
    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700 text-sm">
            <!-- Modal header -->
            <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600" style="background: #f4f5f7;">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                    Order Form
                </h3>
                <button type="button"
                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white" onclick="closeOrderModal()">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 011.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal body (replace this with your actual form) -->
            <div class="p-6 space-y-6" style="background: #f4f5f7;">
                <script>
                    var initialService = "{{ session('service') }}";
                </script>
                 <section class="order" style="background: #f4f5f7;">
        <div class="container lg:px-12 lg:mx-12 px-8">
            <h2 class="text-3xl font-semibold text-center">
                Get Industry’s Fastest Quote in 30 Minutes Only
            </h2>
            
            @if (session('success'))
                <div id="success-alert" class="alert alert-success mx-28 text-center text-green-800 border bg-green-100 py-2 px-2 font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <form  id="order_form" ref="form_data" method="POST" action="{{ route('order') }}" enctype="multipart/form-data">
                @csrf
            <div class="relative w-full px-6 py-6 max-w-7xl mx-auto text-sm" id="app">
              <div class="swiper mySwiper" >
                <div class="swiper-wrapper">
                    <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                      <label class="form-check-label cursor-pointer" for="Sublimation Print">
                      <img src="{{ asset('images/sublimation-print.webp') }}" alt="Sublimation Print" title="Sublimation Print" class="w-24 h-24 object-contain mx-auto">
                        <span class="block">
                            Sublimation Print
                        </span>
                        <button type="button" class="btn_order">
                            <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Sublimation Print" id="Sublimation Print" required
                            {{  (session('service') =="Sublimation Print") ? "checked" : "" }}>
                            <span v-if="service == 'Sublimation Print'" class="text-white absolute custom-radio-icon">
                                <i class="fa-regular fa-square-check"></i>
                            </span>
                        </button>
                    </label>
                    </div>
                  </div>
                    
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                      <label class="form-check-label cursor-pointer" for="Business Patches">
                      <img src="{{ asset('images/business-modal.webp') }}" alt="Business Patches" title="Business Patches" class="w-24 h-24 object-contain mx-auto">
                        <span class="block">
                            Business Patches
                        </span>
                        <button type="button" class="btn_order">
                            <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Business Patches" id="Business Patches" required
                            {{  (session('service') =="Business Patches") ? "checked" : "" }}>
                            <span v-if="service == 'Business Patches'" class="text-white absolute custom-radio-icon">
                                <i class="fa-regular fa-square-check"></i>
                            </span>
                        </button>
                    </label>
                    </div>
                  </div>
            
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Motorcycle Patches">
                      <img src="{{ asset('images/motorcycle-modal.webp') }}" alt="Motorcycle Patches" title="Motorcycle Patches" class="w-24 h-24 object-contain mx-auto">
                        <span class="block">
                            Motorcycle Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Motorcycle Patches" id="Motorcycle Patches" required
                                {{  (session('service') =="Motorcycle Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Motorcycle Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Jacket Patches">
                      <img src="{{ asset('images/jacket-modal.webp') }}" alt="Jacket Patches" title="Jacket Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Jacket Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Jacket Patches" id="Jacket Patches" required
                                {{  (session('service') =="Jacket Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Jacket Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                      <label class="form-check-label cursor-pointer" for="Logo Patches">
                      <img src="{{ asset('images/logo-modal.webp') }}" alt="Logo Patches" title="Logo Patches" class="w-24 h-24 object-contain mx-auto">
                       <span class="block">
                            Logo Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Logo Patches" id="Logo Patches" required
                                {{  (session('service') =="Logo Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Logo Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Velcro Patches">
                      <img src="{{ asset('images/velcro-modal.webp') }}" alt="Velcro Patches" title="Velcro Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                           Velcro Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Velcro Patches" id="Velcro Patches" required
                                {{  (session('service') =="Velcro Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Velcro Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="hat-patches">
                      <img src="{{ asset('images/hat-modal.webp') }}" alt="Hat Patches" title="Hat Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Hat Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Hat Patches" id="hat-patches" required
                                {{  (session('service') =="Hat Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Hat Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Iron Patches">
                      <img src="{{ asset('images/modal-iron.webp') }}" alt="Iron Patches" title="Iron Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Iron On Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Iron Patches" id="Iron Patches" required
                                {{  (session('service') =="Iron Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Iron Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Vector Art">
                      <img src="{{ asset('images/vector-modal.webp') }}" alt="Vector Art" title="Vector Art" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Vector Art
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Vector Art" id="Vector Art" required
                                {{  (session('service') =="Vector Art") ? "checked" : "" }}>
                                <span v-if="service == 'Vector Art'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                     <label class="form-check-label cursor-pointer" for="Fire Department Patches">
                      <img src="{{ asset('images/fire-modal.webp') }}" alt="Fire Department Patches" title="Fire Department Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Fire Department
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Fire Department Patches" id="Fire Department Patches" required
                                {{  (session('service') =="Fire Department Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Fire Department Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Military Patches">
                      <img src="{{ asset('images/modal-military.webp') }}" alt="Military Patches" title="Military Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Military Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Military Patches" id="Military Patches" required
                                {{  (session('service') =="Military Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Military Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Name Patches">
                      <img src="{{ asset('images/name-modal.webp') }}" alt="Name Patches" title="Name Patches" class="w-24 h-24 object-contain mx-auto">
                       <span class="block">
                            Name Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Name Patches" id="Name Patches" required
                                {{  (session('service') =="Name Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Name Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                         <label class="form-check-label cursor-pointer" for="Soccer Patches">
                      <img src="{{ asset('images/soccer-modal.webp') }}" alt="Soccer Patches" title="Soccer Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Soccer Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Soccer Patches" id="Soccer Patches" required
                                {{  (session('service') =="Soccer Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Soccer Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                         <label class="form-check-label cursor-pointer" for="Police Patches">
                      <img src="{{ asset('images/police-modal.webp') }}" alt="Police Patches" title="Police Patches" class="w-24 h-24 object-contain mx-auto">
                     <span class="block">
                            Police Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Police Patches" id="Police Patches" required
                                {{  (session('service') =="Police Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Police Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                         <label class="form-check-label cursor-pointer" for="Morale Patches">
                      <img src="{{ asset('images/morale-modal.webp') }}" alt="Morale Patches" title="Morale Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Morale Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Morale Patches" id="Morale Patches" required
                                {{  (session('service') =="Morale Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Morale Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="pvc-badges">
                      <img src="{{ asset('images/pvc-modal.webp') }}" alt="PVC Patches" title="PVC Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            PVC Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="PVC / Rubber Badges" id="pvc-badges" required
                                {{  (session('service') =="PVC / Rubber Badges") ? "checked" : "" }}>
                                <span v-if="service == 'PVC / Rubber Badges'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                         <label class="form-check-label cursor-pointer" for="Uniform Patches">
                      <img src="{{ asset('images/uniform-modal.webp') }}" alt="Uniform Patches" title="Uniform Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Uniform Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Uniform Patches" id="Uniform Patches" required
                                {{  (session('service') =="Uniform Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Uniform Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                         <label class="form-check-label cursor-pointer" for="Other Type">
                      <img src="{{ asset('images/other.webp') }}" alt="Other Type" title="Other Type" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Other Type
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Other Type" id="Other Type" required
                                {{  (session('service') =="Other Type") ? "checked" : "" }}>
                                <span v-if="service == 'Other Type'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                
                  
                </div>
              </div>
    <!-- Arrows -->
    <div class="swiper-button-prev !text-black " ></div>
    <div class="swiper-button-next !text-black "></div>
</div>
               
                <div class="setp-two lg:mt-0 mt-5" ref="step2">
                    <div class="row">
                        <div class="col-12 col-lg-8">
                            <span class="h4 m-t-30">
                                Step 2. Customize Your Order
                            </span>
                            <p class="pt-3">Select all the accurate options to customize your patches order.</p>
                            <div class="row m-t-20 mb-4 align-items-end">
                                <div class="col-12 col-md-5">
                                    <label for="unit">Select Unit</label>
                                    <select v-model.string="unit" name="unit" id="unit" class="form-select unit_input" aria-label="Unit" required>
                                        <option value="Inch">Inches</option>
                                        <option value="CM">Centimeter</option>
                                        <option value="MM">Millimeter</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-3">
                                    <label for="height">Height</label>
                                    <input type="number" class="form-control unit_input" v-model.string="height" name="height" id="height" min="0" step="any" required placeholder="Height">
                                </div>
                                <div class="col-12 col-md-1 text-center text-bold">
                                    <span class="h3 ">x</span>
                                </div>
                                <div class="col-12 col-md-3">
                                    <label for="width">Width</label>
                                    <input type="number" class="form-control unit_input" v-model.string="width" name="width" id="width" min="0" step="any" required placeholder="Width">
                                </div>
                            </div>
                           <div class="row lead-time align-items-center">
                            <div class="col-12 col-md-4">
                                <div class="form-check p-3">
                                    <input class="form-check-input" type="radio" v-model="delivery" name="delivery" id="standard" value="Standard">
                                    <div class="row align-items-center">
                                        <div class="col-12">
                                            <label class="form-check-label" for="standard">
                                                <span class="h4">
                                                    Standard Delivery
                                                </span>
                                                <p>20 to 30 Days</p>
                                                <!-- 👇 Updated button to trigger radio selection -->
                                                <button type="button" onclick="document.getElementById('standard').click();">
                                                    <span>Select</span>
                                                </button>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                            <div class="col-12 col-md-4">
                                <div class="form-check p-3">
                                    <input class="form-check-input" type="radio" v-model="delivery" name="delivery" id="express" value="Express">
                                    <div class="row align-items-center">
                                        <div class="col-12">
                                            <label class="form-check-label" for="express">
                                                <span class="h4">
                                                    Express Delivery
                                                </span>
                                                <p>10 to 14 Days</p>
                                                <!-- 👇 Updated button to trigger radio selection -->
                                                <button type="button" onclick="document.getElementById('express').click();">
                                                    <span>Select</span>
                                                </button>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            <hr />
                            <div class="row e-coverage">
                                <span class="h4 m-t-30">Embroidery Coverage</span>
                                <div class="col-12 col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="coverage" name="coverage" value="50% Coverage" id="50-coverage" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-3">
                                                <img src="{{asset('images/50  embroidery.webp')}}" class=" img-fluid" alt="50% Coverage" title="50% Coverage" loading="lazy" width="103" height="109">
                                            </div>
                                            <div class="col-6 col-md-9">
                                                <label class="form-check-label" for="50-coverage">
                                                    <span class="h5">
                                                        50% Coverage
                                                    </span>
                                                    <p>Twill backing will be used to make patch with 50% embroidery of the design on it.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="coverage" name="coverage" value="75% Coverage" id="75-coverage" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-3">
                                                <img src="{{asset('images/75  embroidery.webp')}}" class=" img-fluid" alt="75% Coverage" title="75% Coverage" loading="lazy" width="107" height="109">
                                            </div>
                                            <div class="col-6 col-md-9">
                                                <label class="form-check-label" for="75-coverage">
                                                    <span class="h5">
                                                        75% Coverage
                                                    </span>
                                                    <p>Embroidery will cover 75% or less of the surface area of the twill backing to create design and elements.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="coverage" name="coverage" value="100% Coverage" id="100-coverage" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-3">
                                                <img src="{{asset('images/100  embroidery.webp')}}" class=" img-fluid" alt="100% Coverage" title="100% Coverage" loading="lazy" width="111" height="109">
                                            </div>
                                            <div class="col-6 col-md-9">
                                                <label class="form-check-label" for="100-coverage">
                                                    <span class="h5">
                                                        100% Coverage
                                                    </span>
                                                    <p>Patch will be made of 100% embroidery be it the surface and the elements.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr class="mb-4" />
                            <span class="h4 mb-3">Select Required Quantity</span>
                            <div class="row mb-4 mt-3 quantity">
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="quantity_radio" value="25" id="25-pcs" required>
                                    <label class="form-check-label" for="25-pcs">
                                        <span class="h6">
                                            25 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="quantity_radio" value="50" id="50-pcs" required >
                                    <label class="form-check-label" for="50-pcs">
                                        <span class="h6">
                                            50 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio"  name="quantity_radio" value="100" id="100-pcs" required>
                                    <label class="form-check-label" for="100-pcs">
                                        <span class="h6">
                                            100 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio"  name="quantity_radio" value="200" id="200-pcs" required>
                                    <label class="form-check-label" for="200-pcs">
                                        <span class="h6">
                                            200 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="quantity_radio" value="300" id="300-pcs" required>
                                    <label class="form-check-label" for="300-pcs">
                                        <span class="h6">
                                            300 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="quantity_radio" value="500" id="500-pcs" required>
                                    <label class="form-check-label" for="500-pcs">
                                        <span class="h6">
                                            500 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="quantity_radio" value="1000" id="1000-pcs" required>
                                    <label class="form-check-label" for="1000-pcs">
                                        <span class="h6">
                                            1000 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="quantity_radio" value="2000" id="2000-pcs" required>
                                    <label class="form-check-label" for="2000-pcs">
                                        <span class="h6">
                                            2000 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input unit_input" type="checkbox" id="custom-quantity-checkbox">
                                    <label class="form-check-label" for="custom-quantity">
                                        <span class="h6">
                                            Custom Quantity
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-md-4 align-items-center" id="custom-quantity-container" style="display: none;">
                                        <div class="input-group mb-3">
                                            <input class="form-control unit_input" type="number" name="quantity_radio" id="custom-quantity" value="1" 
                                                 placeholder="Custom Pcs" required aria-describedby="custom-quantity-addon">
                                            <span class="input-group-text" id="custom-quantity-addon">
                                                Pcs
                                            </span>
                                        </div>
                                    </div>
                            </div>
                            <!-- Hidden input for quantity -->
                            <input type="hidden" name="quantity" id="quantity">
                            <hr class="mb-4" />
                            <span class="h4 mb-3" ref="step3">
                                Step 3. Select Backing Type
                            </span>
                            <div class="row mb-3 mt-3 backing">
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="backing_type" name="backing" value="Heat Seal" id="heat-seal" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Heat Seal.webp')}}" class=" img-fluid" alt="Heat Seal" title="Heat Seal" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="heat-seal">
                                                    <span class="h5">
                                                        Heat Seal
                                                    </span>
                                                    <p>Patch that can be pasted on cloth by ironing.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="backing_type" name="backing" value="Non-Woven" id="non-woven" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Non Woven.webp')}}" class=" img-fluid" alt="Non-Woven" title="Non-Woven" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="non-woven">
                                                    <span class="h5">
                                                        Non-Woven
                                                    </span>
                                                    <p>Non-woven fibers backing that add stiffness to the badges so they don’t curl up.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="backing_type" name="backing" value="Velcro - Hook & Loop" id="velcro-hook-side" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Velcro hook nd loop.webp')}}" class=" img-fluid" alt="Velcro – Hook & Loop" title="Velcro – Hook & Loop" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="velcro-hook-side">
                                                    <span class="h5">
                                                        Velcro Hook & Loop
                                                    </span>
                                                    <p>Velcro backing provided with both Hook & Loop. Can be stitched/pasted.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="backing_type" name="backing" value="Plastic" id="plastic" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Plastic.webp')}}" class=" img-fluid" alt="Plastic" title="Plastic" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="plastic">
                                                    <span class="h5">
                                                        Plastic
                                                    </span>
                                                    <p>Thin layer of plastic to create supportive and neat finish. This can be sewed on any cloth.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="backing_type" name="backing" value="Sew On" id="sew-on" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Sew On.webp')}}" class=" img-fluid" alt="Sew On" title="Sew On" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="sew-on">
                                                    <span class="h5">
                                                        Sew On
                                                    </span>
                                                    <p>Simple backing can be stitched on cloth.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="backing_type" name="backing" value="Peel & Stick" id="peel-and-stick" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Peel and stick.webp')}}" class=" img-fluid" alt="Peel & Stick" title="Peel & Stick" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="peel-and-stick">
                                                    <span class="h5">
                                                        Peel-and-Stick
                                                    </span>
                                                    <p>A glue is pressed back overlaid with paper to be peeled off at the time of use.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr class="mb-4" />
                            <span class="h4" ref="step4">
                                Select Border Type
                            </span>
                            <div class="row mb-3 mt-3 backing">
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="border_type" name="border_type" value="Merrow" id="border-merrow" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Merrow border.webp')}}" class=" img-fluid" alt="Merrow" title="Merrow" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="border-merrow">
                                                    <span class="h5">
                                                        Merrow
                                                    </span>
                                                    <p>This Boarder wraps around the edges of entire patch and give the fuller embossed effect to the edges.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="border_type" name="border_type" value="Satin" id="border-satin" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Satin border.webp')}}" class=" img-fluid" alt="Satin" title="Satin" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="border-satin">
                                                    <span class="h5">
                                                        Satin
                                                    </span>
                                                    <p>It gives smooth and soft texture to the edges and its flat unlike merrow.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="border_type" name="border_type" value="Laser Cut" id="border-laser" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Laser Cut border.webp')}}" class=" img-fluid" alt="Laser Cut" title="Laser Cut" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="border-laser">
                                                    <span class="h5">
                                                        Laser Cut
                                                    </span>
                                                    <p>Its boarder less heat cut patch suitable for suitable for any type of patches specially for woven.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr class="mb-4"/>
                            <span class="h4" ref="step5">
                                Select Thread
                            </span>
                            <div class="row mb-3 mt-3 backing">
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="thread_type" name="thread_type" value="Normal" id="thread-normal" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Normal thread.webp')}}" class=" img-fluid" alt="Normal" title="Normal" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="thread-normal">
                                                    <span class="h5">
                                                        Normal
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="thread_type" name="thread_type" value="Metallic" id="thread-metallic" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Metallic thread.webp')}}" class=" img-fluid" alt="Metallic" title="Metallic" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="thread-metallic">
                                                    <span class="h5">
                                                        Metallic
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="thread_type" name="thread_type" value="Madeira" id="thread-madeira" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Madiera thread.webp')}}" class=" img-fluid" alt="Madeira" title="Madeira" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="thread-madeira">
                                                    <span class="h5">
                                                        Madeira
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div class="row artwork mb-3 mt-5" ref="step6">
                                <div class="col-12 col-md-6">
                                    <label for="design-name">Design Name</label>
                                    <input type="text" v-model.string="design_name" name="design_name" placeholder="Design Name" class="form-control unit_input" id="design-name" required>
                                </div>
                                <div class="col-12 col-md-6 upload-art-work">
                                    <label for="artwork">File Attachment</label>
                                    <input type="file" class="form-control" id="artwork" name="file[]" ref="art_works" multiple >
                                    <div id="file-names" class="file-names"></div>
                                </div>
                                <div class="col-12 m-t-10">
                                    <label for="details">Details</label>
                                    <textarea class="form-control" v-model.string="details" name="details" id="details"></textarea>
                                </div>
                                <span class="h4 m-t-30">
                                    Account Details
                                </span>
                                <div class="col-12 col-md-6 m-t-10">
                                    <input type="text" v-model.string="name" class="form-control" name="name" placeholder="Full Name" required>
                                </div>
        
                                <div class="col-12 col-md-6 m-t-10">
                                    <input type="text" id="phone" name="phone" class="form-control @error('phone') error-field @enderror" placeholder="Phone Number" value="{{ old('phone') }}" />
                                    <div id="valid-msg" class="hidden font-bold text-black flex items-center">
                                        <span class="text-primary-one text-xl pt-2 ">
                                            <svg class="h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="48px" height="48px"><path fill="#c8e6c9" d="M44,24c0,11.045-8.955,20-20,20S4,35.045,4,24S12.955,4,24,4S44,12.955,44,24z"/><path fill="#4caf50" d="M34.586,14.586l-13.57,13.586l-5.602-5.586l-2.828,2.828l8.434,8.414l16.395-16.414L34.586,14.586z"/></svg>
                                        </span>
                                        <span class="pt-2">
                                            Valid Number
                                        </span>
                                    </div>
                                    <p id="error-msg" class="hidden text-red-500"></p>
                                        @error('phone')
                                            <span class="text-red-500">{{ $message }}</span>
                                        @enderror
                                    <input type="hidden" name="phone" id="phone2" />
                                </div>
                                <div class="col-12 col-md-6 m-t-10">
                                    <input type="email" v-model.string="email" class="form-control" name="email" placeholder="Email Address" required>
                                </div>
                                <div class="col-12 col-md-6 m-t-10">
                                    <input type="text" v-model.string="company" class="form-control" name="company" placeholder="Company Name" required>
                                </div>
                            </div>
                            <div class="row lead-time align-items-center">
                                <div class="col-12">
                                    <div class="form-checkbox">
                                        <input class="form-check-input" type="checkbox" name="non_refundable" value="Non Refundable" id="non-refundable" required>
                                        <label class="form-check-label" for="non-refundable">
                                            I agree once this design is approved, if the quote is accepted and an order is placed into production, this is non-refundable.
                                        </label>
                                    </div>
                                    <div class="form-checkbox">
                                        <input class="form-check-input" type="checkbox" name="t_c" value="I agree to the Terms & Conditions" id="terms-and-conditions" required>
                                        <label class="form-check-label" for="terms-and-conditions">
                                            I agree to the Terms & Conditions.
                                        </label>
                                    </div>
                                    <div class="form-checkbox">
                                        <input class="form-check-input" type="checkbox" name="privacy" value="I agree to the Cookies & Privacy Policies" id="privacy-policy" required>
                                        <label class="form-check-label" for="privacy-policy">
                                            I agree to the Cookies & Privacy Policies.
                                        </label>
                                    </div>
                                    @if(session('error'))
                                    <div class="mx-auto lg:mx-8 ">
                                        <p class="text-red-500 text-base">{{ session('error') }}</p>
                                    </div>
                                     @endif
                                    <div class="w-full">
                                    	<!-- Google Recaptcha -->
                                            <div class="g-recaptcha mt-4" data-sitekey={{config('services.recaptcha.key')}}></div>
                                    </div>
        
                                    <button id="submit" type="submit" class="order-btn text-white font-normal px-2 py-3 rounded-md mt-4" >Complete Quote</button>
                                    <br>
                                    <br>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="order-summery "style="margin-left: 1px; margin-right: 1px;">
                                <span class="text-xl pb-3 font-bold">
                                    Order Summary
                                </span>
                                <br />
                                 <div class="row pt-3">
                                    <div class="col-6">
                                        <span>
                                            Service:
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="h6 " id="badges_type"></span>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Size:
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end check2" id="unit_value">
                                            " x " Inch
                                            {{-- {{ height }}" x {{ width }}" {{ unit  }} --}}
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Embroidery Coverage :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="coverage_value">
                                            {{-- {{ coverage }} --}}
                                        </span>
                                    </div>
                                </div>
                                <hr />
                                <span class="h6">
                                    Further Options:
                                </span>
                                <div class="row">
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Backing :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="backing_type_value">
                                            {{-- {{ backing_type }} --}}
                                        </span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Border Type :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="border_type_value">
                                            {{-- {{ border_type }} --}}
                                        </span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Thread Type :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="thread_type_value">
                                            {{-- {{ thread_type }} --}}
                                        </span>
                                    </div>
                                </div>
                                <hr />
                                <span class="h6">
                                    Details, Artwork & Delivery :
                                </span>
                                <div class="row">
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Design Name :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="design_name">
                                            {{-- {{ design_name }} --}}
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Delivery :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="delivery_value">
                                            {{-- {{ delivery }} --}}
                                        </span>
                                    </div>
                                </div>
                                <hr />
                                <div class="row">
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Quantity :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="quantity_value">
                                            Pcs
                                            {{-- {{ quantity }} Pcs --}}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        
        </div>
    </section>
            </div>
        </div>
    </div>
</div>
@push('free-instant-quote')

<!-- JS -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const quantityRadios = document.querySelectorAll('input[name="quantity_radio"]');
        const customQuantityCheckbox = document.getElementById('custom-quantity-checkbox');
        const customQuantityContainer = document.getElementById('custom-quantity-container');
        const customQuantityInput = document.getElementById('custom-quantity');
        const hiddenQuantityInput = document.getElementById('quantity');

        // Event listener for radio buttons
        quantityRadios.forEach(function (radio) {
            radio.addEventListener('change', function () {
                if (radio.checked) {
                    customQuantityContainer.style.display = 'none';
                    customQuantityCheckbox.checked = false;
                    hiddenQuantityInput.value = radio.value;
                }
            });
        });

        // Event listener for custom quantity checkbox
        customQuantityCheckbox.addEventListener('change', function () {
            if (customQuantityCheckbox.checked) {
                customQuantityContainer.style.display = 'block';
                hiddenQuantityInput.value = customQuantityInput.value;
                quantityRadios.forEach(function (radio) {
                    radio.checked = false;
                    radio.required = false;
                });
            } else {
                customQuantityContainer.style.display = 'none';
                hiddenQuantityInput.value = '';
            }
        });

        // Event listener for custom quantity input
        customQuantityInput.addEventListener('input', function () {
            if (customQuantityCheckbox.checked) {
                hiddenQuantityInput.value = customQuantityInput.value;
            }
        });
    });
</script>

<script>

    let width = '';
    let height = '';
    let service = '';
    let delivery = '';
    let coverage = '';
    let name = '';
    let email = '';
    let phone_no = '';
    $(document).ready(function () {
        // Function to update the displayed quantity value
        function updateQuantityValue() {
            var quantity = $('input[name="quantity_radio"]:checked').val();
            var customQuantityChecked = $('#custom-quantity-checkbox').is(':checked');
            var customQuantityValue = $('#custom-quantity').val();

            if (customQuantityChecked && customQuantityValue) {
                $("#quantity_value").html(customQuantityValue + " Pcs");
            } else if (quantity) {
                $("#quantity_value").html(quantity + " Pcs");
            } else {
                $("#quantity_value").html("No quantity selected");
            }
        }

        // Event listener for changes to the custom quantity input
        $('#custom-quantity').on('keyup', function () {
            updateQuantityValue();
        });

        // Event listener for the custom quantity checkbox
        $('#custom-quantity-checkbox').change(function () {
            if ($(this).is(':checked')) {
                $('#custom-quantity-container').show();
                $('input[name="quantity_radio"]').prop('checked', false);
            } else {
                $('#custom-quantity-container').hide();
                $('#custom-quantity').val(''); // Clear the custom quantity input
            }
            updateQuantityValue();
        });

        // Event listener for radio buttons
        $('input[name="quantity_radio"]').change(function () {
            $('#custom-quantity-checkbox').prop('checked', false);
            $('#custom-quantity-container').hide();
            updateQuantityValue();
        });

        $(".form-check-input").click(function () {
            var badges_type = $('input[name="patch_type"]:checked').val();
            var delivery = $('input[name="delivery"]:checked').val();
            var coverage = $('input[name="coverage"]:checked').val();
            var backing_type = $('input[name="backing"]:checked').val();
            var border_type = $('input[name="border_type"]:checked').val();
            var thread_type = $('input[name="thread_type"]:checked').val();

            updateQuantityValue();

            $("#badges_type").html(badges_type);
            $("#delivery_value").html(delivery);
            $("#coverage_value").html(coverage);
            $("#backing_type_value").html(backing_type);
            $("#border_type_value").html(border_type);
            $("#thread_type_value").html(thread_type);
        });
    });
    $(document).ready(function () {

        $(".unit_input").on('keyup change', function () {
            var width = $("#width").val();
            var height = $("#height").val();
            var unit = $("#unit").val();
            var design_name = $("#design-name").val();
            $("#unit_value").html(width + '" x "' + height + " " + unit);
            $("#design_name").html(design_name);


        });
    });
    
</script>

    <!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    // ✅ Swiper initialization
    const swiper = new Swiper(".mySwiper", {
      slidesPerView: 6,
      spaceBetween: 20,
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      breakpoints: {
        320: { slidesPerView: 1 },
        640: { slidesPerView: 3 },
        768: { slidesPerView: 4 },
        1024: { slidesPerView: 5 },
        1280: { slidesPerView: 6 }
      }
    });
    window.swiper=swiper;

    // ✅ Make selectPatch globally accessible
    window.selectPatch = function (el) {
      const radio = el.querySelector('input[type="radio"]');
      if (!radio) return;

      radio.checked = true;
      radio.dispatchEvent(new Event('change', { bubbles: true }));

      if (window.app && typeof window.app.service !== 'undefined') {
        window.app.service = radio.value;
      }

      document.querySelectorAll('.swiper-slide .selectedPatch')
        .forEach(p => p.classList.remove('selectedPatch'));

      el.querySelector('div').classList.add('selectedPatch');
    };
  });
</script>

{{-- intl Tel Input JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script>
        $(document).ready(function() {
            const phone = document.querySelector("#phone");
            var errorMsg = document.querySelector("#error-msg"),
                validMsg = document.querySelector("#valid-msg");

            // here, the index maps to the error code returned from getValidationError - see readme
            var errorMap = [
                "Invalid number",
                "Invalid country code",
                "Too short",
                "Too long",
                "Invalid number",
            ];

            // initialise plugin
            const phoneInput = window.intlTelInput(phone, {
                preferredCountries: ["us"],
                separateDialCode: true,
                dropdownContainer: document.body,
                customPlaceholder: function(
                    selectedCountryPlaceholder,
                    selectedCountryData
                ) {
                    return "e.g. " + selectedCountryPlaceholder;
                },
                initialCountry: "us",
                geoIpLookup: function(callback) {
                    $.get(
                        "https://ipinfo.io/103.244.175.33?token=1fb4fdd88d0fa0",
                        function() {},
                        "jsonp"
                    ).always(function(resp) {
                        var countryCode =
                            resp && resp.country ? resp.country : "us";
                        // success(countryCode);
                        callback(countryCode);
                    });
                },
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
            });

            var submit = $("#order_form").find(":submit");

            var reset = function() {
                phone.classList.remove("error");
                phone.classList.remove("error-field");
                errorMsg.innerHTML = "";
                errorMsg.classList.add("hidden");
                validMsg.classList.add("hidden");
                submit.attr("disabled", true);
                submit.addClass("btn-disabled");
            };

            // on blur: validate
            phone.addEventListener("blur", function() {
                reset();
                if (phone.value.trim()) {
                    if (phoneInput.isValidNumber()) {
                        validMsg.classList.remove("hidden");
                        submit.attr("disabled", false);
                        submit.removeClass("btn-disabled");
                        submit.removeClass("cursor-not-allowed");
                    } else {
                        submit.addClass("cursor-not-allowed");
                        phone.classList.add("error");
                        phone.classList.add("error-field");
                        var errorCode = phoneInput.getValidationError();
                        errorMsg.innerHTML = errorMap[errorCode];
                        errorMsg.classList.remove("hidden");
                    }
                }
            });

            // on keyup / change flag: reset
            phone.addEventListener("change", reset);
            phone.addEventListener("keyup", reset);

            $("#order_form").submit(function() {
                $("#order_form").find(":submit").attr("disabled", true);
                $("#submit").html("Submiting...");
                const phoneNumber = phoneInput.getNumber();
                $("#phone2").val(phoneNumber);
                return true;
            });
        });
    </script>
    
@endpush

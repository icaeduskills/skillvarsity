@extends('layouts.main')

@section('style')
    <style>
        .aj-university-page {
            --aj-navy: #0b1d3b;
            --aj-navy-light: #142b52;
            --aj-red: #d51f4c;
            --aj-yellow: #f4d94c;
            --aj-ink: #17243b;
            --aj-muted: #68758a;
            --aj-line: #e8ebf1;
            color: var(--aj-muted);
            overflow: hidden;
        }

        .aj-university-page section {
            padding: 82px 0;
        }

        .aj-university-page h1,
        .aj-university-page h2,
        .aj-university-page h3,
        .aj-university-page h4 {
            color: var(--aj-ink);
            font-weight: 700;
        }

        .aj-university-page .aj-section-heading {
            max-width: 860px;
            margin: 0 auto 38px;
            text-align: center;
        }

        .aj-university-page .aj-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            color: var(--aj-red);
            font-size: 15px;
            font-weight: 600;
            line-height: 1.5;
            text-transform: uppercase;
        }

        .aj-university-page .aj-section-heading h2 {
            margin: 0 0 12px;
            font-size: clamp(28px, 3.7vw, 36px);
            letter-spacing: -.035em;
            line-height: 1.18;
        }

        .aj-university-page .aj-section-heading h2 span {
            color: var(--aj-red);
        }

        .aj-university-page .aj-section-heading p {
            max-width: 650px;
            margin: 0 auto;
            font-size: 14px;
            line-height: 1.8;
        }

        .aj-university-page .aj-button {
            display: inline-flex;
            min-height: 43px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 10px 19px;
            border: 1px solid var(--aj-red);
            border-radius: 30px;
            background: var(--aj-red);
            box-shadow: 0 8px 18px rgba(213, 31, 76, .2);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.3;
            text-decoration: none;
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .aj-university-page .aj-button:hover {
            transform: translateY(-2px);
            background: #b9163d;
            box-shadow: 0 12px 24px rgba(213, 31, 76, .25);
            color: #fff;
        }

        .aj-university-page .aj-button-outline {
            border-color: rgba(255, 255, 255, .65);
            background: transparent;
            box-shadow: none;
            color: #fff;
        }

        .aj-university-page .aj-button-outline:hover {
            border-color: #fff;
            background: rgba(255, 255, 255, .1);
            color: #fff;
        }

        .aj-hero-section {
            position: relative;
            padding: 64px 0 72px !important;
            background:
                radial-gradient(circle at 90% 10%, rgba(116, 72, 152, .2), transparent 28%),
                linear-gradient(115deg, #0a1a36 0%, #10264b 100%);
        }

        .aj-hero-section::after {
            position: absolute;
            right: -120px;
            bottom: -240px;
            width: 460px;
            height: 460px;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .aj-hero-copy {
            position: relative;
            z-index: 1;
            padding: 20px 0;
        }

        .aj-hero-section .aj-eyebrow {
            color: var(--aj-yellow);
        }

        .aj-hero-copy h1 {
            margin: 0 0 16px;
            color: #fff;
            font-size: clamp(34px, 4vw, 52px);
            letter-spacing: -.04em;
            line-height: 1.1;
        }

        .aj-hero-copy > p {
            margin: 0 0 20px;
            color: #d3dced;
            font-size: 14px;
            line-height: 1.8;
        }

        .aj-hero-copy > ul {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 18px 0 0;
            padding: 0;
            list-style: none;
        }

        .aj-hero-copy > ul li {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 11px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 999px;
            background: rgba(255, 255, 255, .08);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.4;
        }

        .aj-hero-copy > ul li i {
            display: inline-grid;
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
            place-items: center;
            border-radius: 50%;
            background: rgba(244, 217, 76, .17);
            color: var(--aj-yellow);
            font-size: 9px;
        }

        .aj-hero-location {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            max-width: 440px;
            margin: 0 0 16px;
            padding: 13px 15px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 12px;
            background: rgba(255, 255, 255, .07);
            color: #d9e1ef;
            font-size: 12px;
            line-height: 1.6;
        }

        .aj-hero-location > i {
            display: grid;
            width: 32px;
            height: 32px;
            flex: 0 0 32px;
            place-items: center;
            border-radius: 9px;
            background: var(--aj-red);
            color: #fff;
        }

        .aj-hero-location strong,
        .aj-hero-location small {
            display: block;
        }

        .aj-hero-location strong {
            margin-bottom: 2px;
            color: #fff;
            font-size: 13px;
        }

        .aj-hero-location small {
            color: #bdc9dc;
            font-size: 11px;
        }

        .aj-hero-location a {
            display: inline-block;
            margin-top: 5px;
            color: var(--aj-yellow);
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
        }

        .aj-recognition-list {
            margin-top: 24px;
        }

        .aj-recognition-list ul {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .aj-recognition-list li {
            display: inline-flex;
            min-height: 34px;
            align-items: center;
            gap: 7px;
            padding: 7px 10px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 8px;
            background: #fff;
            color: var(--aj-ink);
            font-size: 10px;
            font-weight: 700;
            line-height: 1.2;
        }

        .aj-recognition-list img {
            width: 22px;
            height: 22px;
            border-radius: 5px;
            object-fit: cover;
        }

        .aj-hero-visual {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
            padding: 0 12px 20px;
        }

        .aj-hero-image {
            width: 100%;
            height: clamp(300px, 34vw, 430px);
            border: 5px solid rgba(255, 255, 255, .18);
            border-radius: 20px;
            background: #203657;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .28);
            object-fit: cover;
        }

        .aj-image-badge {
            position: absolute;
            display: flex;
            gap: 10px;
            align-items: center;
            padding: 10px 13px;
            border: 1px solid rgba(11, 29, 59, .08);
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 12px 28px rgba(0, 0, 0, .16);
            color: var(--aj-ink);
            font-size: 10px;
            line-height: 1.4;
        }

        .aj-image-badge i {
            display: grid;
            width: 31px;
            height: 31px;
            flex: 0 0 31px;
            place-items: center;
            border-radius: 8px;
            background: #fff0f3;
            color: var(--aj-red);
            font-size: 13px;
        }

        .aj-image-badge strong,
        .aj-image-badge small {
            display: block;
        }

        .aj-image-badge strong {
            font-size: 10px;
        }

        .aj-image-badge small {
            color: var(--aj-muted);
            font-size: 9px;
        }

        .aj-image-badge-top {
            top: 24px;
            left: -3px;
        }

        .aj-image-badge-bottom {
            right: -3px;
            bottom: 0;
        }

        .aj-floating-enquire {
            position: fixed;
            z-index: 1000;
            right: 20px;
            bottom: 24px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 18px;
            border-radius: 28px;
            background: var(--aj-red);
            box-shadow: 0 9px 24px rgba(213, 31, 76, .35);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .aj-floating-enquire:hover {
            background: #b9163d;
            color: #fff;
        }

        .aj-about-section {
            background: #f6f8fc;
        }

        .aju-stats {
            margin-top: 24px;
        }

        .aju-stats ul {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .aju-stats li {
            position: relative;
            display: flex;
            min-width: 0;
            flex-direction: column;
            justify-content: center;
            min-height: 104px;
            padding: 18px 18px 18px 22px;
            overflow: hidden;
            border: 1px solid #e4e9f1;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 8px 22px rgba(11, 29, 59, .05);
            text-align: left;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .aju-stats li::before {
            position: absolute;
            top: 18px;
            bottom: 18px;
            left: 0;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: var(--aj-red);
            content: "";
        }

        .aju-stats li:hover {
            transform: translateY(-3px);
            box-shadow: 0 13px 28px rgba(11, 29, 59, .1);
        }

        .aju-stats li strong {
            color: var(--aj-navy);
            font-size: clamp(24px, 3vw, 32px);
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1.1;
        }

        .aju-stats li strong span {
            color: var(--aj-red);
        }

        .aju-stats li > span {
            margin-top: 7px;
            color: var(--aj-muted);
            font-size: 15px;
            font-weight: 500;
            letter-spacing: .08em;
            line-height: 1.4;
            text-transform: uppercase;
        }

        .aj-about-section .aj-section-heading {
            margin-bottom: 28px;
        }

        .aj-about-copy {
            color: var(--aj-muted);
            font-size: 13px;
            line-height: 1.85;
        }

        .aj-about-copy > :last-child {
            margin-bottom: 0;
        }

        .aj-about-copy h3,
        .aj-about-copy h4 {
            margin: 18px 0 8px;
            font-size: 18px;
        }

        .aj-about-highlights {
            height: 100%;
            padding: 24px;
            border: 1px solid var(--aj-line);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 12px 32px rgba(11, 29, 59, .04);
        }

        .aj-about-highlights h3 {
            margin: 0 0 16px;
            font-size: 18px;
        }

        .aj-about-highlights ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .aj-about-highlights li {
            position: relative;
            margin: 0 0 13px;
            padding-left: 24px;
            color: var(--aj-muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .aj-about-highlights li:last-child {
            margin-bottom: 0;
        }

        .aj-about-highlights li::before {
            position: absolute;
            top: 2px;
            left: 0;
            color: var(--aj-red);
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-size: 12px;
            font-weight: 900;
        }

        .aj-about-stat {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-top: 20px;
            padding: 16px;
            border: 1px solid #f5e1e6;
            border-radius: 12px;
            background: #fff7f9;
        }

        .aj-about-stat strong {
            color: var(--aj-red);
            font-size: 26px;
            line-height: 1;
        }

        .aj-about-stat span {
            color: var(--aj-muted);
            font-size: 11px;
            font-weight: 600;
        }

        .aj-reasons-section {
            background: #fff;
        }

        .aj-reason-card {
            position: relative;
            height: 100%;
            padding: 20px;
            border: 1px solid var(--aj-line);
            border-top: 3px solid var(--aj-navy);
            border-radius: 12px;
            background: #fff;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .aj-reason-card:hover,
        .aj-program-card:hover,
        .aj-campus-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 36px rgba(11, 29, 59, .1);
        }

        .aj-reason-number {
            display: inline-grid;
            width: 30px;
            height: 30px;
            margin-bottom: 12px;
            place-items: center;
            border-radius: 50%;
            background: #fff0f3;
            color: var(--aj-red);
            font-size: 11px;
            font-weight: 800;
        }

        .aj-reason-card h3 {
            margin: 0 0 7px;
            font-size: 14px;
        }

        .aj-reason-card p {
            margin: 0;
            color: var(--aj-muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .aj-reason-more {
            margin-top: 28px;
        }

        .aj-reason-more h3,
        .aj-facility-title {
            margin: 0 0 12px;
            font-size: 15px;
        }

        .aj-reason-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px 24px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .aj-reason-list li {
            color: var(--aj-muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .aj-reason-list i {
            margin-right: 7px;
            color: var(--aj-red);
        }

        .aj-facilities {
            margin-top: 24px;
        }

        .aj-facilities-content ul {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .aj-facilities-content li {
            padding: 8px 12px;
            border: 1px solid var(--aj-line);
            border-radius: 24px;
            background: #fff;
            color: var(--aj-ink);
            font-size: 11px;
        }

        .aj-about-cta {
            padding: 33px 0 !important;
            background: var(--aj-navy);
            text-align: center;
        }

        .aj-about-cta h2 {
            margin: 0 0 16px;
            color: #fff;
            font-size: clamp(20px, 3vw, 28px);
        }

        .aj-alliance-section {
            background: #fff6f8;
        }

        .aj-alliance-card {
            height: 100%;
            padding: 28px;
            border: 1px solid rgba(11, 29, 59, .08);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 12px 34px rgba(11, 29, 59, .06);
        }

        .aj-alliance-card-dark {
            background: var(--aj-navy);
            color: #c9d4e5;
        }

        .aj-alliance-card-dark h3 {
            color: #fff;
        }

        .aj-alliance-label {
            display: inline-block;
            margin-bottom: 14px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #fff0f3;
            color: var(--aj-red);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .aj-alliance-card-dark .aj-alliance-label {
            background: rgba(244, 217, 76, .13);
            color: var(--aj-yellow);
        }

        .aj-alliance-card h3 {
            margin: 0 0 8px;
            font-size: 18px;
        }

        .aj-alliance-card p,
        .aj-alliance-card li {
            font-size: 12px;
            line-height: 1.75;
        }

        .aj-alliance-card ul {
            margin: 16px 0 0;
            padding: 0;
            list-style: none;
        }

        .aj-alliance-card li {
            margin-top: 8px;
        }

        .aj-alliance-card li i {
            margin-right: 7px;
            color: var(--aj-red);
        }

        .aj-alliance-card-dark li i {
            color: var(--aj-yellow);
        }

        .aj-tools-section {
            background: #fff;
        }

        .aj-tools-list {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }

        .aj-tool-item {
            display: flex;
            min-height: 72px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px;
            border: 1px solid var(--aj-line);
            border-radius: 11px;
            background: #fff;
            box-shadow: 0 5px 16px rgba(11, 29, 59, .04);
            color: var(--aj-ink);
            font-size: 12px;
            font-weight: 700;
            text-align: center;
        }

        .aj-tool-item i {
            color: var(--aj-red);
            font-size: 17px;
        }

        .aj-programmes-section {
            background: #f7f8fb;
        }

        .aj-program-card {
            background: #fff;
        }

        .aj-program-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            color: var(--aj-muted);
            font-size: 12px;
            line-height: 1.55;
        }

        .aj-program-table th,
        .aj-program-table td {
            padding: 14px 12px;
            border: transparent !important;
            text-align: left;
            vertical-align: middle;
        }

        .aj-program-table .aj-program-main-row:last-child td {
            border-bottom: 0;
        }

        .aj-program-course-cell {
            width: 38%;
        }

        .aj-program-duration-cell,
        .aj-program-entry-cell {
            width: 20%;
        }

        .aj-program-actions-cell {
            width: 22%;
        }

        .aj-program-course {
            display: grid;
            grid-template-columns: 72px minmax(0, 1fr);
            grid-template-areas:
                "image title"
                "image credential";
            grid-template-rows: auto auto;
            align-items: center;
            gap: 0 12px;
        }

        .aj-program-image {
            display: block;
            grid-area: image;
            width: 72px;
            height: 60px;
            overflow: hidden;
            background: #f2f3f6;
        }

        .aj-program-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .aj-program-course h3 {
            grid-area: title;
            min-width: 0;
            margin: 0 0 8px;
            font-size: 15px;
            line-height: 1.35;
        }

        .aj-program-course h3 a {
            color: inherit;
            text-decoration: none;
        }

        .aj-program-course h3 a:hover {
            color: var(--aj-red);
        }

        .aj-program-credential {
            grid-area: credential;
            margin: 0;
            color: var(--aj-muted);
            font-size: 11px;
            line-height: 1.5;
        }

        .aj-program-facts {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .aj-program-facts li {
            display: flex;
            align-items: flex-start;
            gap: 7px;
            margin: 3px 0;
            line-height: 1.4;
        }

        .aj-program-facts i {
            flex: 0 0 14px;
            margin-top: 2px;
            color: var(--aj-red);
        }

        .aj-program-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 6px;
        }

        .aj-program-actions .aj-button {
            min-height: 44px;
            padding: 9px 12px;
            border-color: var(--aj-red);
            border-radius: 5px;
            background: var(--aj-red);
            box-shadow: none;
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
        }

        .aj-program-actions .aj-button:hover {
            border-color: #b9163d;
            background: #b9163d;
        }

        .aj-program-actions .aj-button-light {
            border-color: var(--aj-red) !important;
            background: #fff !important;
            color: var(--aj-red) !important;
        }

        .aj-program-actions .aj-button-light:hover {
            background: rgba(213, 31, 76, .06) !important;
            color: #b9163d !important;
        }

        .aj-button-light {
            border-color: var(--aj-line) !important;
            background: #fff !important;
            box-shadow: none !important;
            color: var(--aj-ink) !important;
        }

        .aj-careers-section {
            background: #f6f8fc;
        }

        .aj-career-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .aj-career-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 12px;
            border: 1px solid var(--aj-line);
            border-radius: 8px;
            background: #fff;
            color: var(--aj-ink);
            font-size: 11px;
            font-weight: 600;
        }

        .aj-career-pill i {
            color: var(--aj-red);
        }

        .aj-career-note {
            height: 100%;
            padding: 24px;
            border-radius: 16px;
            background: var(--aj-navy);
            color: #d2dced;
        }

        .aj-career-note h3 {
            margin: 0 0 10px;
            color: #fff;
            font-size: 17px;
        }

        .aj-career-note p,
        .aj-career-note li {
            font-size: 11px;
            line-height: 1.7;
        }

        .aj-career-note ul {
            margin: 12px 0 0;
            padding: 0;
            list-style: none;
        }

        .aj-career-note li {
            margin-top: 7px;
        }

        .aj-career-note li i {
            margin-right: 7px;
            color: var(--aj-yellow);
        }

        

        .aj-internship-section {
            background:
                radial-gradient(circle at 90% 0, rgba(255, 255, 255, .12), transparent 25%),
                linear-gradient(120deg, #d51f4c, #aa143d);
        }

        .aj-internship-section .aj-eyebrow,
        .aj-internship-section .aj-section-heading h2,
        .aj-internship-section .aj-section-heading p {
            color: #fff;
        }

        .aj-internship-section .row > .col-12 > ul {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .aj-internship-section .row > .col-12 > ul > li {
            position: relative;
            height: 100%;
            padding: 21px 21px 21px 58px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 13px;
            background: rgba(255, 255, 255, .1);
            color: rgba(255, 255, 255, .82);
        }

        .aj-internship-section .row > .col-12 > ul > li::before {
            position: absolute;
            top: 21px;
            left: 21px;
            color: #ffe456;
            font-size: 22px;
            font-family: "Font Awesome 6 Pro";
            font-style: normal;
            font-weight: 900;
            line-height: 1;
        }

        .aj-internship-section .row > .col-12 > ul > li:nth-child(1)::before {
            content: "\f0b1";
        }

        .aj-internship-section .row > .col-12 > ul > li:nth-child(2)::before {
            content: "\f508";
        }

        .aj-internship-section .row > .col-12 > ul > li:nth-child(3)::before {
            content: "\f2b5";
        }

        .aj-internship-section .row > .col-12 > ul > li h3 {
            margin: 0 0 7px;
            color: #fff;
            font-size: 16px;
        }

        .aj-internship-section .row > .col-12 > ul > li p {
            margin: 0;
            font-size: 14px;
            line-height: 1.7;
            color: #fff;
        }

        .aj-recruiters {
            margin-top: 22px;
            padding: 18px;
            border-radius: 14px;
            background: #fff;
            color: var(--aj-ink);
        }

        .aj-recruiters h3 {
            margin: 0 0 14px;
            font-size: 13px;
        }

        .aj-recruiter-logos {
            overflow: hidden;
        }

        .aj-recruiter-track {
            display: flex;
            width: max-content;
            animation: aj-recruiter-marquee 30s linear infinite;
        }

        .aj-recruiter-set {
            display: flex;
            flex: 0 0 auto;
            gap: 10px;
            padding-right: 10px;
        }

        .aj-recruiter-logos img {
            flex: 0 0 clamp(130px, 18vw, 170px);
            width: auto;
            height: 48px;
            padding: 7px;
            border: 1px solid var(--aj-line);
            border-radius: 8px;
            background: #fff;
            object-fit: contain;
        }

        .aj-recruiter-logos:hover .aj-recruiter-track,
        .aj-recruiter-logos:focus-within .aj-recruiter-track {
            animation-play-state: paused;
        }

        .aj-recruiter-logos:focus-visible {
            outline: 2px solid var(--aj-red);
            outline-offset: 3px;
        }

        @keyframes aj-recruiter-marquee {
            to {
                transform: translateX(-50%);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .aj-recruiter-logos {
                overflow-x: auto;
                padding-bottom: 6px;
                scroll-snap-type: x mandatory;
                scrollbar-color: rgba(213, 31, 76, .6) #f1f2f5;
                scrollbar-width: thin;
                -webkit-overflow-scrolling: touch;
            }

            .aj-recruiter-track {
                width: max-content;
                animation: none;
            }

            .aj-recruiter-set-duplicate {
                display: none;
            }

            .aj-recruiter-logos img {
                scroll-snap-align: start;
            }
        }

        .aj-recruiter-logos::-webkit-scrollbar {
            height: 6px;
        }

        .aj-recruiter-logos::-webkit-scrollbar-track {
            border-radius: 6px;
            background: #f1f2f5;
        }

        .aj-recruiter-logos::-webkit-scrollbar-thumb {
            border-radius: 6px;
            background: rgba(213, 31, 76, .6);
        }

        .aj-faq-section {
            background: #fff6f8;
        }

        .aj-faq-group {
            margin-bottom: 24px;
        }

        .aj-faq-group h3 {
            margin: 0 0 10px;
            color: var(--aj-red);
            font-size: 13px;
        }

        .aj-faq-item {
            margin-bottom: 9px;
            border: 1px solid var(--aj-line);
            border-radius: 9px;
            background: #fff;
        }

        .aj-faq-item[open] {
            border-color: rgba(213, 31, 76, .35);
            box-shadow: 0 5px 16px rgba(213, 31, 76, .05);
        }

        .aj-faq-item summary {
            position: relative;
            padding: 14px 42px 14px 15px;
            color: var(--aj-ink);
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            list-style: none;
        }

        .aj-faq-item summary::-webkit-details-marker {
            display: none;
        }

        .aj-faq-item summary::after {
            position: absolute;
            top: 50%;
            right: 15px;
            color: var(--aj-red);
            content: "+";
            font-size: 18px;
            transform: translateY(-50%);
        }

        .aj-faq-item[open] summary::after {
            content: "\2212";
        }

        .aj-faq-item p {
            margin: 0;
            padding: 0 15px 15px;
            color: var(--aj-muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .aj-apply-section {
            background:
                radial-gradient(circle at 12% 100%, rgba(213, 31, 76, .22), transparent 25%),
                var(--aj-navy);
            text-align: center;
        }

        .aj-apply-section .aj-eyebrow {
            color: var(--aj-yellow);
        }

        .aj-apply-section h2 {
            margin: 0 0 12px;
            color: #fff;
            font-size: clamp(27px, 4vw, 40px);
        }

        .aj-apply-section p {
            max-width: 640px;
            margin: 0 auto 22px;
            color: #d2dced;
            font-size: 13px;
            line-height: 1.8;
        }

        .aj-university-page .gallery-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 68px 0 !important;
            background:
                radial-gradient(circle at 8% 10%, rgba(213, 31, 76, .07), transparent 25%),
                linear-gradient(180deg, #f8faff 0%, #fff 100%);
        }

        .aj-university-page .gallery-page .sec-title {
            margin-bottom: 28px;
        }

        .aj-university-page .gallery-page .sec-title__title {
            margin: 0;
            font-size: clamp(28px, 3.5vw, 40px);
            letter-spacing: -.035em;
            line-height: 1.2;
            text-align: center;
        }

        .aj-university-page .gallery-page .sec-title__title__shape {
            display: inline-flex;
            align-items: baseline;
            gap: .22em;
        }

        .aj-university-page .gallery-page .sec-title__title__text {
            color: var(--aj-navy);
        }

        .aj-university-page .gallery-page .sec-title__title__shape > span:not(.sec-title__title__text) {
            color: var(--aj-red);
            font-size: .72em;
            font-weight: 600;
        }

        .aj-university-page .gallery-filter-wrapper {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 9px;
            margin: 0 auto 28px;
        }

        .aj-university-page .gallery-filter-btn {
            min-height: 40px;
            padding: 9px 17px;
            border: 1px solid #e4e9f2;
            border-radius: 999px;
            background: #fff;
            color: #56647a;
            cursor: pointer;
            font: inherit;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.2;
            transition: border-color .2s ease, background .2s ease, color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .aj-university-page .gallery-filter-btn:hover,
        .aj-university-page .gallery-filter-btn.active {
            transform: translateY(-1px);
            border-color: var(--aj-navy);
            background: var(--aj-navy);
            box-shadow: 0 7px 16px rgba(11, 29, 59, .14);
            color: #fff;
        }

        .aj-university-page .gallery-filter-btn:focus-visible,
        .aj-university-page .gallery-image-link:focus-visible {
            outline: 3px solid rgba(213, 31, 76, .45);
            outline-offset: 3px;
        }

        .aj-university-page .gallery-custom-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .aj-university-page .gallery-custom-item {
            min-width: 0;
            aspect-ratio: 4 / 3;
        }

        .gallery-page .gallery-custom-item[hidden] {
            display: none !important;
        }

        .aj-university-page .gallery-image-link {
            position: relative;
            display: block;
            width: 100%;
            height: 100%;
            overflow: hidden;
            border: 4px solid #fff;
            border-radius: 18px;
            background: #e8edf5;
            box-shadow: 0 10px 28px rgba(11, 29, 59, .12);
            text-decoration: none;
        }

        .aj-university-page .gallery-image-link img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
        }

        .aj-university-page .gallery-image-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(180deg, rgba(11, 29, 59, .04), rgba(11, 29, 59, .62));
            opacity: 0;
            transition: opacity .25s ease;
        }

        .aj-university-page .gallery-image-overlay i {
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            border-radius: 50%;
            background: #fff;
            color: var(--aj-red);
            font-size: 16px;
            transform: scale(.8);
            transition: transform .25s ease;
        }

        .aj-university-page .gallery-image-count {
            display: none;
        }

        .aj-university-page .gallery-image-link:hover img,
        .aj-university-page .gallery-image-link:focus-visible img {
            transform: scale(1.06);
        }

        .aj-university-page .gallery-image-link:hover .gallery-image-overlay,
        .aj-university-page .gallery-image-link:focus-visible .gallery-image-overlay {
            opacity: 1;
        }

        .aj-university-page .gallery-image-link:hover .gallery-image-overlay i,
        .aj-university-page .gallery-image-link:focus-visible .gallery-image-overlay i {
            transform: scale(1);
        }

        @media (max-width: 991.98px) {
            .aj-university-page section {
                padding: 64px 0;
            }

            .aj-university-page .gallery-custom-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .aj-hero-section {
                padding: 50px 0 58px !important;
            }

            .aj-hero-visual {
                max-width: 600px;
            }

            .aj-hero-image {
                height: 360px;
            }

            .aj-tools-list {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .aj-internship-section .row > .col-12 > ul {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .aj-program-image {
                width: 64px;
                height: 56px;
            }

            .aj-program-course {
                grid-template-columns: 64px minmax(0, 1fr);
            }

            .aj-program-actions {
                justify-content: flex-start;
            }
        }

        @media (max-width: 575.98px) {
            .aj-university-page section {
                padding: 52px 0;
            }

            .aj-university-page .gallery-page {
                padding: 48px 0 !important;
            }

            .aj-university-page .gallery-page .sec-title {
                margin-bottom: 22px;
            }

            .aj-university-page .gallery-filter-wrapper {
                justify-content: flex-start;
                flex-wrap: nowrap;
                overflow-x: auto;
                margin: 0 -12px 20px;
                padding: 3px 12px 8px;
                scrollbar-width: thin;
            }

            .aj-university-page .gallery-filter-btn {
                flex: 0 0 auto;
                min-height: 38px;
                padding: 8px 14px;
            }

            .aj-university-page .gallery-custom-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .aj-university-page .gallery-custom-item {
                aspect-ratio: 1 / 1;
            }

            .aj-university-page .gallery-image-link {
                border-width: 3px;
                border-radius: 13px;
            }

            .aj-university-page .gallery-image-overlay i {
                width: 36px;
                height: 36px;
                font-size: 14px;
            }

            .aj-university-page .aj-section-heading {
                margin-bottom: 28px;
            }

            .aju-stats ul {
                gap: 10px;
            }

            .aju-stats li {
                min-height: 92px;
                padding: 15px 12px 15px 17px;
            }

            .aju-stats li strong {
                font-size: 24px;
            }

            .aj-hero-section {
                padding: 38px 0 46px !important;
            }

            .aj-hero-copy {
                padding: 0;
            }

            .aj-hero-copy h1 {
                font-size: 35px;
            }

            .aj-hero-copy > p {
                font-size: 13px;
            }

            .aj-hero-copy > ul {
                gap: 7px;
            }

            .aj-hero-copy > ul li {
                padding: 7px 9px;
                font-size: 10px;
            }

            .aj-hero-image {
                height: 270px;
                border-width: 4px;
                border-radius: 15px;
            }

            .aj-image-badge {
                padding: 8px 10px;
            }

            .aj-image-badge-top {
                top: 17px;
                left: 0;
            }

            .aj-image-badge-bottom {
                right: 0;
            }

            .aj-reason-list {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .aj-tools-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 9px;
            }

            .aj-tool-item {
                min-height: 62px;
                padding: 9px;
                font-size: 10px;
            }

            .aj-campus-card {
                height: 170px;
            }

            .aj-internship-section .row > .col-12 > ul {
                grid-template-columns: 1fr;
            }

            .aj-program-table,
            .aj-program-table tbody {
                display: block;
                width: 100%;
            }

            .aj-program-table .aj-program-main-row {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                border-bottom: 1px solid var(--aj-line);
            }

            .aj-program-table .aj-program-main-row:last-child {
                border-bottom: 0;
            }

            .aj-program-table .aj-program-main-row > td {
                display: block;
                width: auto;
                padding: 10px;
                border: 0;
            }

            .aj-program-table .aj-program-course-cell,
            .aj-program-table .aj-program-actions-cell {
                grid-column: 1 / -1;
            }

            .aj-program-image {
                width: 56px;
                height: 52px;
            }

            .aj-program-course {
                grid-template-columns: 56px minmax(0, 1fr);
            }

            .aj-program-course h3 {
                font-size: 13px;
            }

            .aj-program-actions {
                justify-content: stretch;
            }

            .aj-program-actions .aj-button {
                min-height: 40px;
                flex: 1;
                padding: 8px;
                font-size: 11px;
            }

            .aj-floating-enquire {
                right: 12px;
                bottom: 12px;
                padding: 11px 14px;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $universityTitle = $universityName ?? $contentMain->name;
        $aboutEyebrow = $contentMain->getCustomField('about_eyebrow', 'About ' . $universityTitle);
        $aboutHeading = $contentMain->getCustomField('about_heading', 'A Modern University With a Strong Legacy');
        $highlightsHeading = $contentMain->getCustomField('highlights_heading', 'At a glance');
        $heroImage = !empty($contentMain->featured_image)
            ? getSizedImage($contentMain->featured_image)
            : asset('assets/frontend/img/gallery-1.webp');
        $programCount = isset($universityCourses) ? $universityCourses->count() : 0;
        $campusGallery = [
            ['image' => 'gallery-1.webp', 'caption' => 'Campus entrance'],
            ['image' => 'gallery-2.webp', 'caption' => 'Learning spaces'],
            ['image' => 'gallery-3.webp', 'caption' => 'Student community'],
            ['image' => 'gallery-4.webp', 'caption' => 'Campus activities'],
            ['image' => 'gallery-5.webp', 'caption' => 'Convocation'],
            ['image' => 'gallery-6.webp', 'caption' => 'Classroom learning'],
            ['image' => 'gallery-7.webp', 'caption' => 'Student life'],
            ['image' => 'gallery-8.webp', 'caption' => 'Industry interaction'],
        ];
    @endphp

    <main class="aj-university-page">
        <section class="aj-hero-section" aria-labelledby="aj-hero-title">
            <div class="container th-container4">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="aj-hero-copy">
                            <span class="aj-eyebrow">In association with SkillVarsity</span>
                            <h1 id="aj-hero-title">{{ $universityTitle }}</h1>
                            <p>{{ $contentMain->excerpt }}</p>
                            <div class="aj-hero-location">
                                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                <span>
                                    <strong>{{ $universityTitle }}</strong>
                                    <small>{{ $contentMain->location }}</small>
                                    <a class="popup-content" href="#lead-generate-popup">Click here to enquire about admission</a>
                                </span>
                            </div>
                            
                            <ul>
                                <li><i class="fa-solid fa-check" aria-hidden="true"></i> Paid Internships</li>
                                <li><i class="fa-solid fa-check" aria-hidden="true"></i> Skill Based Practical training</li>
                            </ul>
                            <div class="aj-recognition-list">
                                {!! $contentMain->university_recognitions !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="aj-hero-visual">
                            <img class="aj-hero-image" src="{{ $heroImage }}" alt="{{ $universityTitle }} campus">
                            
                        </div>
                        
                        <div class="text-center mt-5">
                            <a class="aj-button aj-button-outline" href="#aj-programmes">
                                Explore Courses <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<section class="aju-about-section" id="about">

    <div class="container th-container4">

        <!-- SECTION HEADING -->
        <div class="aju-about-heading">

            <div class="aju-eyebrow">
                <span class="aju-eyebrow-line"></span>
                About {{ $universityTitle }}
            </div>

            <h2>
                {{ $contentMain->about_title }}
            </h2>

            <p>
                {{ $contentMain->about_short_description }}
            </p>

        </div>


        <div class="aju-about-layout">

            <!-- LEFT CONTENT -->
            <div class="aju-about-left">

                <div class="aju-intro">

                    <!-- <h3>
                       {{ $contentMain->about_sub_title }}
                    </h3> -->

                    {!! $contentMain->description !!}

                </div>


                <!-- STATISTICS -->
                <div class="aju-stats">
                    <ul>
                        <li>
                            <strong>7,000<span>+</span></strong>
                            <span>Students</span>
                        </li>
                        <li>
                            <strong>40</strong>
                            <span>Programmes</span>
                        </li>
                        <li>
                            <strong>7</strong>
                            <span>Schools</span>
                        </li>
                        <li>
                            <strong>190<span>+</span></strong>
                            <span>Faculty</span>
                        </li>
                    </ul>
                </div>


                <!-- RANKINGS -->
                <div class="aju-ranking-section">

                    <div class="aju-ranking-heading">

                        <div class="aju-ranking-icon">
                            <i class="fa-solid fa-trophy"></i>
                        </div>

                        <div>
                            <h4>Recent Rankings</h4>
                        </div>

                    </div>

                    {!! $contentMain->university_recent_rankings !!}
                </div>

            </div>


            <!-- RIGHT CONTENT -->
            <div class="aju-about-right">

                <div class="aju-glance-header">
                    <div>
                        <span class="aju-glance-subtitle">University Overview</span>
                        <h3>At a <span>Glance</span></h3>
                    </div>
                </div>

                <div class="aju-glance-list">

                    {!! $contentMain->university_overviews !!}

                </div>

            </div>

        </div>

    </div>

</section>

<section class="aju-why-section" id="why">
    <div class="container">
        <!-- Section Heading -->
        <div class="aju-why-heading">
            <span class="aju-why-eyebrow">Why Choose Us</span>
            <h2>
                {!! $contentMain->why_choose_us_title !!}
            </h2>

        </div>


        <!-- Top Six Reasons -->
        <div class="aju-reason-grid">

            {!! $contentMain->why_choose_us_six_points !!}

        </div>


        <!-- More Reasons -->
        <div class="aju-more-reasons">

            <div class="aju-why-subheading">
                <span>+</span>
                <h3>More reasons students choose {{ $universityTitle }}</h3>
            </div>

           {!! $contentMain->more_reasons_to_choose !!}

        </div>

    </div>

</section>

<section class="aju-admission-cta py-0">

    <div class="container">

        <div class="aju-cta-inner">

            <div class="aju-cta-content">


                <h3>
                    Ready to begin your journey at
                    <strong>{{ $universityTitle }}?</strong>
                </h3>


                <a class="aju-cta-button js-enquire popup-content" href="#lead-generate-popup">
                    Apply for Admission
                    <span>&#8594;</span>
                </a>

            </div>
        </div>

    </div>

</section>

        <section class="aju-skillvarsity-alliance">
    <div class="container">

        <div class="aju-alliance-heading">
            <span class="aju-alliance-eyebrow">The Skillvarsity & Arka Jain University Alliance</span>
            <h2>{{ $contentMain->alliance_section_title }}</h2>
            {!! $contentMain->alliance_section_description !!}
        </div>

        <div class="aju-alliance-partners">

            <!-- Academic Partner -->
            <article class="aju-partner aju-academic-partner">

                <div class="aju-partner-top">
                    <span class="aju-partner-label">
                        <i class="fa-solid fa-building-columns"></i>
                        THE ACADEMIC PARTNER
                    </span>
                    <span class="aju-partner-number">01</span>
                </div>

                <div class="aju-partner-title">
                    <span class="aju-partner-symbol">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </span>
                    <div>
                        <h3>{{ $universityTitle }}</h3>
                        <p class="aju-partner-location">
                            <i class="fa-solid fa-location-dot"></i>
                            {{ $contentMain->short_location }}
                        </p>
                    </div>
                </div>

                <div class="aju-partner-divider"></div>

                {!! $contentMain->university_highlights !!}
            </article>

            <!-- Plus Connector -->
            <div class="aju-alliance-connector">
                <span>+</span>
            </div>

            <!-- SkillVarsity Partner -->
            <article class="aju-partner aju-skilling-partner">

                <div class="aju-partner-top">
                    <span class="aju-partner-label">
                        <i class="fa-solid fa-bolt"></i>
                        THE SKILLING &amp; CAREER PARTNER
                    </span>
                    <span class="aju-partner-number">02</span>
                </div>

                <div class="aju-partner-title">
                    <span class="aju-partner-symbol">
                        <i class="fa-solid fa-briefcase"></i>
                    </span>
                    <div>
                        <h3>SkillVarsity <span>·</span> ICA Edu Skills</h3>
                        <p class="aju-partner-location">
                            <i class="fa-solid fa-bullseye"></i>
                            Making graduates job-ready
                        </p>
                    </div>
                </div>

                <div class="aju-partner-divider"></div>

                <ol>
                    <li>
                        <span>Industry skill papers and professional certification</span>
                    </li>
                    <li>
                        <span>Simulation-software training on real industry tools</span>
                    </li>
                    <li>
                        <span>1-year paid internship with placement assistance</span>
                    </li>
                </ol>
            </article>

        </div>
    </div>
</section>

<section class="aju-tools-section">

    <div class="aju-tools-heading">
        <span class="aju-tools-eyebrow">Hands-on Tools</span>

        <h2>{{ $contentMain->tools_section_title }}</h2>

        <p>
            {{ $contentMain->tools_section_description }}
        </p>
    </div>

    <div class="aju-tools-slider">

        <ul>

            <!-- FIRST SET -->
            <li>
                <img src="https://cdn.simpleicons.org/microsoftexcel/217346"
                     alt="Microsoft Excel">
                <strong>Microsoft Excel</strong>
            </li>

            <li>
                <img src="https://cdn.simpleicons.org/zoho/EA4335"
                     alt="Zoho">
                <strong>Zoho Books</strong>
            </li>

            <li>
                <img src="https://cdn.simpleicons.org/sap/0FA6D6"
                     alt="SAP">
                <strong>SAP</strong>
            </li>

            <li>
                <img src="https://cdn.simpleicons.org/powerbi/F2C811"
                     alt="Power BI">
                <strong>Power BI</strong>
            </li>

            <li>
                <img src="https://cdn.simpleicons.org/tableau/5C6692"
                     alt="Tableau">
                <strong>Tableau</strong>
            </li>

            <li>
                <img src="https://cdn.simpleicons.org/mysql/4479A1"
                     alt="MySQL">
                <strong>MySQL</strong>
            </li>

            <li>
                <img src="https://cdn.simpleicons.org/sap/0FA6D6"
                     alt="SAP FICO">
                <strong>SAP FICO</strong>
            </li>

            <li>
                <strong class="aju-cleartax-mark" aria-hidden="true">●</strong>
                <strong>ClearTax</strong>
            </li>

            <li>
                <img src="https://cdn.simpleicons.org/pandas/150458"
                     alt="Pandas">
                <strong>Pandas</strong>
            </li>

            <li>
                <strong class="aju-tally-mark" aria-hidden="true">T</strong>
                <strong>TallyPrime</strong>
            </li>


            <!-- DUPLICATE SET FOR CONTINUOUS SLIDING -->
            <li aria-hidden="true">
                <img src="https://cdn.simpleicons.org/microsoftexcel/217346" alt="">
                <strong>Microsoft Excel</strong>
            </li>

            <li aria-hidden="true">
                <img src="https://cdn.simpleicons.org/zoho/EA4335" alt="">
                <strong>Zoho Books</strong>
            </li>

            <li aria-hidden="true">
                <img src="https://cdn.simpleicons.org/sap/0FA6D6" alt="">
                <strong>SAP</strong>
            </li>

            <li aria-hidden="true">
                <img src="https://cdn.simpleicons.org/powerbi/F2C811" alt="">
                <strong>Power BI</strong>
            </li>

            <li aria-hidden="true">
                <img src="https://cdn.simpleicons.org/tableau/5C6692" alt="">
                <strong>Tableau</strong>
            </li>

            <li aria-hidden="true">
                <img src="https://cdn.simpleicons.org/mysql/4479A1" alt="">
                <strong>MySQL</strong>
            </li>

            <li aria-hidden="true">
                <img src="https://cdn.simpleicons.org/sap/0FA6D6" alt="">
                <strong>SAP FICO</strong>
            </li>

            <li aria-hidden="true">
                <strong class="aju-cleartax-mark" aria-hidden="true">●</strong>
                <strong>ClearTax</strong>
            </li>

            <li aria-hidden="true">
                <img src="https://cdn.simpleicons.org/pandas/150458" alt="">
                <strong>Pandas</strong>
            </li>

            <li aria-hidden="true">
                <strong class="aju-tally-mark" aria-hidden="true">T</strong>
                <strong>TallyPrime</strong>
            </li>

        </ul>

    </div>

</section>

<section class="aj-programmes-section" id="aj-programmes" aria-labelledby="aj-programmes-title">
    <div class="container">
        <div class="aj-section-heading">
            <span class="aj-eyebrow">Course details</span>
            <h2 id="aj-programmes-title">{{ $contentMain->course_details_title }}</h2>
            <p>{{ $contentMain->course_details_description }}</p>
        </div>
        <div class="row g-3">
            <div class="col-12">
                <article class="aj-program-card">
                    <table class="aj-program-table">
                        <caption class="visually-hidden">Programme details for BBA in FinTech and AI</caption>
                        <thead class="visually-hidden">
                            <tr>
                                <th scope="col">Programme</th>
                                <th scope="col">Duration and internship</th>
                                <th scope="col">Eligibility and mode</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="aj-program-main-row border-bottom">
                                <td class="aj-program-course-cell">
                                    <header class="aj-program-course">
                                        <span class="aj-program-image">
                                            <img src="{{ asset('assets/frontend/img/courses/bba-fintech-and-ai.webp') }}" alt="BBA in FinTech and AI" loading="lazy">
                                        </span>
                                        <h3><a href="#lead-generate-popup" class="popup-content">BBA in FinTech &amp; AI</a></h3>
                                        <p class="aj-program-credential">AJU degree + ICA professional certification</p>
                                    </header>
                                </td>
                                <td class="aj-program-duration-cell">
                                    <ul class="aj-program-facts">
                                        <li><i class="fa-solid fa-clock" aria-hidden="true"></i><span>4 years, CBCS</span></li>
                                        <li><i class="fa-solid fa-briefcase" aria-hidden="true"></i><span>1-yr paid internship</span></li>
                                    </ul>
                                </td>
                                <td class="aj-program-entry-cell">
                                    <ul class="aj-program-facts">
                                        <li><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i><span>Eligibility: 10+2</span></li>
                                        <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>Classroom (on-campus)</span></li>
                                    </ul>
                                </td>
                                <td class="aj-program-actions-cell">
                                    <nav class="aj-program-actions" aria-label="Programme actions">
                                        <a class="aj-button popup-content" href="#lead-generate-popup"><i class="fa-solid fa-download" aria-hidden="true"></i>Brochure</a>
                                        <a class="aj-button aj-button-light popup-content" href="#lead-generate-popup">Know More<i class="fa-solid fa-caret-right" aria-hidden="true"></i></a>
                                    </nav>
                                </td>
                            </tr>
                            <tr class="aj-program-main-row border-bottom">
                                <td class="aj-program-course-cell">
                                    <header class="aj-program-course">
                                        <span class="aj-program-image">
                                            <img src="{{ asset('assets/frontend/img/courses/bba-fintech-and-ai.webp') }}" alt="BBA in FinTech and AI" loading="lazy">
                                        </span>
                                        <h3><a href="#lead-generate-popup" class="popup-content">BBA in FinTech &amp; AI</a></h3>
                                        <p class="aj-program-credential">AJU degree + ICA professional certification</p>
                                    </header>
                                </td>
                                <td class="aj-program-duration-cell">
                                    <ul class="aj-program-facts">
                                        <li><i class="fa-solid fa-clock" aria-hidden="true"></i><span>4 years, CBCS</span></li>
                                        <li><i class="fa-solid fa-briefcase" aria-hidden="true"></i><span>1-yr paid internship</span></li>
                                    </ul>
                                </td>
                                <td class="aj-program-entry-cell">
                                    <ul class="aj-program-facts">
                                        <li><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i><span>Eligibility: 10+2</span></li>
                                        <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>Classroom (on-campus)</span></li>
                                    </ul>
                                </td>
                                <td class="aj-program-actions-cell">
                                    <nav class="aj-program-actions" aria-label="Programme actions">
                                        <a class="aj-button popup-content" href="#lead-generate-popup"><i class="fa-solid fa-download" aria-hidden="true"></i>Brochure</a>
                                        <a class="aj-button aj-button-light popup-content" href="#lead-generate-popup">Know More<i class="fa-solid fa-caret-right" aria-hidden="true"></i></a>
                                    </nav>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="aju-career-section">
    <div class="aju-career-container">

        <!-- Heading -->
        <div class="aju-career-heading">
            <span class="aju-career-eyebrow">Career Opportunities</span>

            <h2>{{ $contentMain->career_opportunities_title }}</h2>

            <p>
                {{ $contentMain->career_opportunities_description }}
            </p>
        </div>

        <div class="aju-career-layout">

            <!-- Career Opportunities -->
            <div class="aju-career-roles-area">

                <div class="aju-career-subheading">
                    <span>CAREER PATHS</span>
                    <h3>Explore Your Career Possibilities</h3>
                </div>

{!! $contentMain->career_roles !!}

            </div>

            <!-- Practical Skills -->
            <div class="aju-career-note">
                <h3>
                    Why Practical
                    <span>Skills Matter</span>
                </h3>

                <p>
                    {{ $contentMain->skills_descriptions }}
                </p>

                <div class="aju-career-note-divider"></div>

                {!! $contentMain->job_skills_points !!}
            </div>

        </div>
    </div>
</section>

<!-- <section class="campus-area-2 position-relative overflow-hidden space" id="campus-sec">
    <div class="container th-container3">
        <div class="row justify-content-lg-between justify-content-center align-items-center">
            <div class="col-lg-8 col-12">
                <div class="title-area text-center text-lg-start">
                    <span class="sub-title text-anim">Campus Life</span>
                    <h2 class="sec-title text-anim2">A Living Campus, Inside And Outside Class</h2>
                </div>
            </div>
        </div>
        <div class="campus-gallery">
            <ul>
                <li>
                    <a class="campus-card-5 popup-image" href="{{ url('assets/frontend/img/gallery-1.webp') }}">
                        <img src="{{ url('assets/frontend/img/gallery-1.webp') }}" alt="Campus gallery photo 01" loading="lazy">
                        <strong>Campus Life 01</strong>
                    </a>
                </li>
                <li>
                    <a class="campus-card-5 popup-image" href="{{ url('assets/frontend/img/gallery-2.webp') }}">
                        <img src="{{ url('assets/frontend/img/gallery-2.webp') }}" alt="Campus gallery photo 02" loading="lazy">
                        <strong>Campus Life 02</strong>
                    </a>
                </li>
                <li>
                    <a class="campus-card-5 popup-image" href="{{ url('assets/frontend/img/gallery-3.webp') }}">
                        <img src="{{ url('assets/frontend/img/gallery-3.webp') }}" alt="Campus gallery photo 03" loading="lazy">
                        <strong>Campus Life 03</strong>
                    </a>
                </li>
                <li>
                    <a class="campus-card-5 popup-image" href="{{ url('assets/frontend/img/gallery-4.webp') }}">
                        <img src="{{ url('assets/frontend/img/gallery-4.webp') }}" alt="Campus gallery photo 04" loading="lazy">
                        <strong>Campus Life 04</strong>
                    </a>
                </li>
                <li>
                    <a class="campus-card-5 popup-image" href="{{ url('assets/frontend/img/gallery-5.webp') }}">
                        <img src="{{ url('assets/frontend/img/gallery-5.webp') }}" alt="Campus gallery photo 05" loading="lazy">
                        <strong>Campus Life 05</strong>
                    </a>
                </li>
                <li>
                    <a class="campus-card-5 popup-image" href="{{ url('assets/frontend/img/gallery-6.webp') }}">
                        <img src="{{ url('assets/frontend/img/gallery-6.webp') }}" alt="Campus gallery photo 06" loading="lazy">
                        <strong>Campus Life 06</strong>
                    </a>
                </li>
                <li>
                    <a class="campus-card-5 popup-image" href="{{ url('assets/frontend/img/gallery-7.webp') }}">
                        <img src="{{ url('assets/frontend/img/gallery-7.webp') }}" alt="Campus gallery photo 07" loading="lazy">
                        <strong>Campus Life 07</strong>
                    </a>
                </li>
                <li>
                    <a class="campus-card-5 popup-image" href="{{ url('assets/frontend/img/gallery-8.webp') }}">
                        <img src="{{ url('assets/frontend/img/gallery-8.webp') }}" alt="Campus gallery photo 08" loading="lazy">
                        <strong>Campus Life 08</strong>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</section> -->

<section class="aj-internship-section" id="aj-internship" aria-labelledby="aj-internship-title">
    <div class="container">
        <div class="aj-section-heading text-lg-start mx-lg-0">
            <span class="aj-eyebrow">Internship &amp; placement support</span>
            <h2 id="aj-internship-title">{{ $contentMain->internship_section_title }}</h2>
            <p class="mx-lg-0">{{ $contentMain->internship_section_description }}</p>
        </div>
        <div class="row g-3">
            <div class="col-12">
               {!! $contentMain->internship_section_details !!}

            </div>
        </div>
        <div class="aj-recruiters">
            <h3 id="aj-recruiters-title">Recruiters and industry partners</h3>
            <div class="aj-recruiter-logos" role="region" aria-labelledby="aj-recruiters-title" tabindex="0">
                <div class="aj-recruiter-track">
                    <div class="aj-recruiter-set">
                        <img src="{{ asset('assets/frontend/img/top-companies-logo/logo-1.webp') }}" alt="Industry partner" loading="lazy">
                        <img src="{{ asset('assets/frontend/img/top-companies-logo/logo-2.webp') }}" alt="Industry partner" loading="lazy">
                        <img src="{{ asset('assets/frontend/img/top-companies-logo/logo-3.webp') }}" alt="Industry partner" loading="lazy">
                        <img src="{{ asset('assets/frontend/img/top-companies-logo/logo-4.webp') }}" alt="Industry partner" loading="lazy">
                        <img src="{{ asset('assets/frontend/img/top-companies-logo/logo-5.webp') }}" alt="Industry partner" loading="lazy">
                        <img src="{{ asset('assets/frontend/img/top-companies-logo/logo-6.webp') }}" alt="Industry partner" loading="lazy">
                    </div>
                    <div class="aj-recruiter-set aj-recruiter-set-duplicate" aria-hidden="true">
                        <img src="{{ asset('assets/frontend/img/top-companies-logo/logo-1.webp') }}" alt="" loading="lazy">
                        <img src="{{ asset('assets/frontend/img/top-companies-logo/logo-2.webp') }}" alt="" loading="lazy">
                        <img src="{{ asset('assets/frontend/img/top-companies-logo/logo-3.webp') }}" alt="" loading="lazy">
                        <img src="{{ asset('assets/frontend/img/top-companies-logo/logo-4.webp') }}" alt="" loading="lazy">
                        <img src="{{ asset('assets/frontend/img/top-companies-logo/logo-5.webp') }}" alt="" loading="lazy">
                        <img src="{{ asset('assets/frontend/img/top-companies-logo/logo-6.webp') }}" alt="" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

        <!-- <section class="aj-faq-section" id="aj-faq" aria-labelledby="aj-faq-title">
            <div class="container">
                <div class="aj-section-heading">
                    <span class="aj-eyebrow">Frequently asked questions</span>
                    <h2 id="aj-faq-title">Your Questions, <span>Answered</span></h2>
                    <p>Find helpful information about admissions, location, programmes and career support.</p>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="aj-faq-group">
                            <h3><i class="fa-solid fa-graduation-cap me-2" aria-hidden="true"></i>Admission</h3>
                            <details class="aj-faq-item" open>
                                <summary>What is the eligibility for these programmes?</summary>
                                <p>Applicants should have passed the Senior Secondary (10+2) examination from a recognised board. Contact an advisor for programme-specific eligibility details.</p>
                            </details>
                            <details class="aj-faq-item">
                                <summary>How do I apply for admission?</summary>
                                <p>Submit an enquiry and a SkillVarsity career counsellor can guide you through programme options and the application process.</p>
                            </details>
                            <details class="aj-faq-item">
                                <summary>What documents are needed at admission?</summary>
                                <p>Document requirements can vary by programme. An advisor can share the latest checklist for your application.</p>
                            </details>
                        </div>
                        <div class="aj-faq-group">
                            <h3><i class="fa-solid fa-location-dot me-2" aria-hidden="true"></i>Location &amp; study</h3>
                            <details class="aj-faq-item">
                                <summary>Where is {{ $universityTitle }} located?</summary>
                                <p>{{ $contentMain->location ?: 'Contact an advisor for campus location and visit information.' }}</p>
                            </details>
                            <details class="aj-faq-item">
                                <summary>Are the programmes on-campus or online?</summary>
                                <p>Study mode depends on the selected programme. Contact an advisor for details about the course you are interested in.</p>
                            </details>
                            <details class="aj-faq-item">
                                <summary>Is accommodation available?</summary>
                                <p>Please contact the university or an admission advisor for current accommodation information.</p>
                            </details>
                        </div>
                        <div class="aj-faq-group">
                            <h3><i class="fa-solid fa-book-open me-2" aria-hidden="true"></i>Course details</h3>
                            <details class="aj-faq-item">
                                <summary>Which courses are offered through SkillVarsity?</summary>
                                <p>Available programmes are listed in the course section above. Speak with an advisor for current options.</p>
                            </details>
                            <details class="aj-faq-item">
                                <summary>What tools and skills will I learn?</summary>
                                <p>Training may include business software, analytical tools and career-readiness skills relevant to your chosen programme.</p>
                            </details>
                            <details class="aj-faq-item">
                                <summary>What career support is provided?</summary>
                                <p>Career guidance, internship opportunities and placement assistance may be available subject to programme terms and eligibility.</p>
                            </details>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->

        @if(!empty($galleryImg))
        <section class="gallery-page my-5" id="gallerySection">
            <div class="container">

                <div class="sec-title sec-title--center">
                    <h3 class="sec-title__title">
                        <span class="sec-title__title__shape">
                            <span class="sec-title__title__text">Events</span>
                            <span>and</span>
                            <span class="sec-title__title__text">Activities</span>
                        </span>
                    </h3>
                </div>

                {{-- Gallery Tabs --}}
                <div class="gallery-filter-wrapper">
                    <button type="button"
                            class="gallery-filter-btn active"
                            aria-pressed="true"
                            data-filter="all">
                        All
                    </button>

                    @foreach($galleryImg as $key => $gallery)
                        <button type="button"
                                class="gallery-filter-btn"
                                aria-pressed="false"
                                data-filter="{{ $key }}">
                            {{ $gallery['name'] }}
                        </button>
                    @endforeach
                </div>

                {{-- Gallery Grid --}}
                <div class="gallery-custom-grid">

                    @foreach($galleryImg as $key => $gallery)

                        @if(!empty($gallery['images']))
                            @foreach($gallery['images'] as $img)

                                <div class="gallery-custom-item"
                                    data-category="{{ $key }}">

                                    <a href="{{ url('/public/university/'.$img) }}"
                                    class="gallery-image-link"
                                    data-category="{{ $key }}"
                                    title="{{ $gallery['name'] ?? 'Gallery Image' }}">

                                        <img src="{{ url('/public/university/'.$img) }}"
                                            alt="{{ $gallery['name'] ?? 'Gallery Image' }}"
                                            loading="lazy">

                                        <span class="gallery-image-overlay">
                                            <i class="fa fa-plus"></i>
                                        </span>

                                        <span class="gallery-image-count"></span>

                                    </a>

                                </div>

                            @endforeach
                        @endif

                    @endforeach

                </div>

            </div>
        </section>
        @endif

        @include('common.faqs')

        <section class="aj-apply-section" id="aj-apply" aria-labelledby="aj-apply-title">
            <div class="container">
            
                <h2 id="aj-apply-title">{{ $contentMain->cta_title }}</h2>
                <p>{{ $contentMain->cta_description }}.</p>
                <a class="aj-button popup-content" href="#lead-generate-popup">{{ $contentMain->final_cta_button }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </section>
    </main>

    <a class="aj-floating-enquire popup-content" href="#lead-generate-popup" aria-label="Enquire now">
        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Enquire Now
    </a>
@endsection

@section('scripts')
    <script>
        (function () {
            const gallerySection = document.getElementById('gallerySection');

            if (gallerySection) {
                const filterButtons = gallerySection.querySelectorAll('.gallery-filter-btn');
                const galleryItems = gallerySection.querySelectorAll('.gallery-custom-item');

                filterButtons.forEach(function (button) {
                    button.addEventListener('click', function () {
                        const filter = button.dataset.filter;

                        filterButtons.forEach(function (filterButton) {
                            const isActive = filterButton === button;
                            filterButton.classList.toggle('active', isActive);
                            filterButton.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                        });

                        galleryItems.forEach(function (item) {
                            item.hidden = filter !== 'all' && item.dataset.category !== filter;
                        });
                    });
                });
            }
        }());

        $('#gallerySection .gallery-image-link').magnificPopup({
            type: 'image',
            mainClass: 'mfp-zoom-in',
            removalDelay: 260,
            gallery: {
                enabled: true
            },
            image: {
                tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',
                titleSrc: function (item) {
                    return item.el.attr('title');
                }
            }
        });
    </script>
@endsection

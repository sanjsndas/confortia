<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />		
		<link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet" />	
			
		<title>Confortiapgs : Request accepted!</title>		
		<meta property="og:image" content="logo.png" />
		<meta property="og:title" content="Confortiapgs : Request accepted!" />	
		<meta name="description" content="Confortiapgs : Request accepted!" />
		<meta property="og:description" content="Confortiapgs : Request accepted!" />
      	

	   <link rel="shortcut icon" href="logo.png" type="image/x-icon" />
		<style>
			:root { 
				--bg-color-1:#608ace;				
				--bg-color-2:#0d024b;
				--bg-color-3:#E2703A;

				--color-activ:#fdde52;
                --white-color: #fff;
				--section-color:#f3f4f9;
				--black-color: #040807;
				--hover-tranz: all .5s cubic-bezier(.3,1,.35,1) 0s;		
			
			}
			
			body{			
				direction: ltr;
				font-family: 'Zilla Slab', sans-serif !important;
				font-size: 16px;
				margin: 0;
				padding: 0;
				line-height: 1.3; 				
			
			}
            html {
				scroll-behavior: smooth;
			} 
			* {
			box-sizing: border-box;
			margin: 0;
			padding: 0;
			}
			a{
			text-decoration: none;
			list-style: none;
			cursor: pointer;
			}           
			input:focus, textarea:focus, select:focus {
			outline: none;
			}
			h2{
			font-size: clamp(21px,4vw,36px)!important;
			}
			img, video{
			max-width: 100%;
			}
			ul{
			list-style: none;               
			}
			[type='checkbox'] {
			box-sizing: border-box;
			padding: 0;
			}
			
			
			.base-btn{
			display: inline-block;
			padding: 14px 20px; 
			width: fit-content;
			font-size: 16px; 
			font-weight: 700; 
			text-align: center;
			text-decoration: none;
			cursor: pointer; 
			outline: none;
			border-radius: 5px; 
			transition: background-color 0.3s ease; 
			}
			.btn-1 {
			display: inline-flex;
			position: relative;
			align-items: center;    
			color: #FFF;    
			text-transform: uppercase;    
			background: var(--black-color);    
			border: 2px solid #BFE2FF;
			overflow: hidden;
			z-index: 1;
			}
			.btn-1:hover,
			.btn-1:active,
			.btn-1:focus {
			color: #FFF;
			}
			.btn-1:before,
			.btn-1:after {
			content: '';
			position: absolute;
			top: 50%;
			width: 20px;
			height: 100%;
			background-color: #bb5502;
			z-index: -1;
			}
			.btn-1:before {
			left: -20px;
			transform: translate(-50%, -50%);
			}
			.btn-1:after {
			right: -20px;
			transform: translate(50%, -50%);
			}
			.btn-1:hover:before,
			.btn-1:active:before,
			.btn-1:focus:before {
			animation: from-left 0.5s both;
			}
			.btn-1:hover:after,
			.btn-1:active:after,
			.btn-1:focus:after {
			animation: from-right 0.5s both;
			}
			@keyframes from-right {
				0% {
					right: -20px;
				}
				50% {
					right: 50%;
					width: 20px;
				}
				100% {
					right: 50%;
					width: 100%;
				}
			}
			@keyframes from-left {
				0% {
					left: -20px;
				}
				50% {
					left: 50%;
					width: 20px;
				}
				100% {
					left: 50%;
					width: 100%;
				}
			}

						

			.btn-2 {
			cursor: pointer;
			padding: 14px 30px;
			border-radius: 10px;

			border-style: double;
			font-weight: 500;
			background-image: linear-gradient(
				rgb(54, 53, 53),
				rgb(0, 0, 0),
				rgb(54, 54, 54)
			);
			color: rgb(164, 164, 162);			
			border-color: rgb(0, 0, 0);
			transition: 400ms;
			}

			.btn-2:hover {
			transition: 400ms;
			border-style: double;
			border-color: rgb(208, 207, 207);
			color: rgb(219, 216, 216);
			font-size: 16px;
			text-shadow: 1px 10px 5px rgb(61, 61, 61);
			}
			.btn-3 {			
			
			padding: 14px 20px;
			border: 1px solid  var(--color-activ);
			outline: none;
			background-color: var(--color-activ);
			color:#151515;
			transition: 1s;
			border-radius: 0.3em;
			font-size: 16px;
			font-weight: 700;
			}				

			.btn-3:hover {
			color: #fff;			
			background-color: var(--bg-color-2);
			}		

		
			.btn-4 {
			position: relative;
			margin: 0;
			width: fit-content;
			text-align: center;
			padding:14px 20px;
			outline: none;
			text-decoration: none;
			display: flex;
			justify-content: center;
			align-items: center;
			cursor: pointer;
			border: 1px solid var(--white-section);
			text-transform: uppercase;
			background-color: #333;
			border-radius: 5px;
			color: #fff;
			font-weight: 400;
			font-size: 15px;
			font-family: inherit;
			z-index: 0;
			overflow: hidden;
			transition: all 0.3s cubic-bezier(0.02, 0.01, 0.47, 1);
			}

			.btn-4:hover {
			animation: sh0 0.5s ease-in-out both;
			}

			@keyframes sh0 {
			0% {
				transform: rotate(0deg) translate3d(0, 0, 0);
			}

			25% {
				transform: rotate(7deg) translate3d(0, 0, 0);
			}

			50% {
				transform: rotate(-7deg) translate3d(0, 0, 0);
			}

			75% {
				transform: rotate(1deg) translate3d(0, 0, 0);
			}

			100% {
				transform: rotate(0deg) translate3d(0, 0, 0);
			}
			}

			.btn-4:hover span {
			animation: storm 0.7s ease-in-out both;
			animation-delay: 0.06s;
			}

			.btn-4::before,
			.btn-4::after {
			content: '';
			position: absolute;
			right: 0;
			bottom: 0;
			width: 100px;
			height: 100px;
			border-radius: 50%;
			background: #fff;
			opacity: 0;
			transition: transform 0.15s cubic-bezier(0.02, 0.01, 0.47, 1), opacity 0.15s cubic-bezier(0.02, 0.01, 0.47, 1);
			z-index: -1;
			transform: translate(100%, -25%) translate3d(0, 0, 0);
			}

			.btn-4:hover::before,
			.btn-4:hover::after {
			opacity: 0.15;
			transition: transform 0.2s cubic-bezier(0.02, 0.01, 0.47, 1), opacity 0.2s cubic-bezier(0.02, 0.01, 0.47, 1);
			}

			.btn-4:hover::before {
			transform: translate3d(50%, 0, 0) scale(0.9);
			}

			.btn-4:hover::after {
			transform: translate(50%, 0) scale(1.1);
			}
			.btn-5 {
			text-decoration: none;
			display: inline-block; 
			padding: 14px 20px;
			position: relative;
			border-radius: 0;
			border: 2px solid #fff;
			color: var(--black-color); 
			transition: .4s;
			background-color:  var(--color-activ);
			}
			.btn-5:after {
			content: "";
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			width: 100%;
			height: 100%;
			margin: auto;
			border: 2px solid rgba(0, 0, 0, 0);
			transition: .4s;
			}
			.btn-5:hover:after {
			border-color: #fff;
			width: calc(100% - 10px);
			height: calc(100% + 10px);
			}
			.btn-5:hover,.btn-5:focus{
			color: var(--black-color);
			}
			.container-wrapper { 
				width: 100%;
				padding-left: 14px;
				padding-right: 14px; 
				margin-left: auto;
				margin-right: auto; 				
			}
			.hadder-lend{
				background-color: var(--section-color);
			}
			.hadder-lend_top{
				padding: 14px 0;
				border-bottom: 2px solid var(--bg-color-2);
			}
			.hadder-lend_contact{
				display: inline-flex;
				flex-wrap: wrap;
				align-items: center;				
				justify-content:  center;
				gap: 23px;
			}
			.hadder-lend_contact li{
				position: relative;
				
				display: flex;
				align-items: center;
				gap: 14px;
			}

			.tel::before{
				content: "\260E";
				font-size: 18px;
				color: var(--bg-color-2);
			}
			.mail::before{
				content: "\2709";
				font-size: 20px;
				color: var(--bg-color-2)
			}
			.hadder-lend_contact li:not(:last-child) {
				padding: 0 20px;
				border-inline-end: 1px solid #e1e1e1;
			}
			.link-top{
				word-break: break-all;
				font-size: 14px;
				color: var(--black-color);
				transition: var(--hover-tranz);
			}
			.hadder-lend_contact li:hover .link-top{
				color: var(--bg-color-2);
			}
			.hadder-lend_bg{
				padding: 14px 0;
				
			}
			.group-blok{
				display: flex;
				flex-direction: column-reverse;
			}
			.bg-op{
               background-image: url(graphics/overlay-bg_q900.png);
				background-position: center;
				background-repeat: no-repeat;
				background-size: cover;
			}
			.hadder-lend_nav-blok{
				display: flex;
				flex-direction: row;
				align-items: center;
				flex-wrap: wrap;
				gap: 20px;
				justify-content: space-between;
			}
			.hadder-lend_logo{
				display: flex;
				gap: 14px;
				align-items: center;
				img{
					width: auto;
					height: 40px;
					object-fit: contain;
				}
				color: var(--black-color);
				font-size: 17px;
				font-weight:500;
			}
			.nav-list{
				display: flex;
				flex-wrap: wrap;
				justify-content: center;
				gap: 20px;

			}
			.nav-link{
				display: block;
				padding: 14px 0;
				font-size: 17px;
				font-weight: 500;
				text-align: center;
				color: var(--black-color);
				transition: var(--hover-tranz);
			}
			.hover-link{
				
				position: relative;
			}
			.hover-link::before{
				position: absolute;
				content: "";
				left: 0;
				bottom: -3px;
				width: 0%;
				height: 3px;
				background-color: var(--bg-color-2);
				transition: var(--hover-tranz);
			}
			.nav-list li:hover .hover-link::before{
				width: 100%;
			}
			.nav-list li:hover .nav-link{
				color: var(--bg-color-2);
			}
			.section-top{
				padding: 90px 0;
				overflow: hidden;
				background-color: var(--bg-color-2);
			}
			.hero-content{
				margin-bottom: 45px;
				display: flex;
				flex-direction: column;
				gap: 30px;
			}
			.hero-content_title{
				font-size: 35px;
				color: var(--white-color);
				font-weight: 700;
			}
			.hero-content_text{
				position: relative;				
				font-size: 20px;
				color: var(--white-color);
				font-style: italic;
			}
			.svg-hero{
				float: left;
				margin: 20px;
				margin-top: 0;
				margin-left: 0;
			
			   animation: rotateRays 10s linear infinite;
			   svg{
				width: 50px;
				height: 50px;
				fill: var(--bg-color-2);
				stroke:var(--color-activ);
			
			   }
			}
			@keyframes rotateRays {
				0% {
					transform: rotate(0deg);
				}
				100% {
					transform: rotate(360deg);
				}
			}
			.hero-img-wrapper{
				position: relative;
				perspective: 1000px;				
				border-radius: 30px;
				padding-left: 0;
                padding-right: 0;
			}
			.hero-img-iner-wrapper{
             
			  overflow: hidden;
			  transform-style: preserve-3d;
			  transform: translate3d(0px, 0px, 0px) scale3d(1, 1, 1) rotateX(38deg) rotateY(0deg) rotateZ(0deg) skew(0deg, 0deg);
			   transition: transform 3s ease;
			}
			
			

			.d-image {
				width: 100%;
				transform-origin: 50% 0;
                box-shadow: 0 5px 7px 0 rgba(0, 0, 0, 0.35);
				height: 400px;
				border-radius: 14px;
				object-fit: cover;
				border-bottom: 4px solid var(--white-color);
				
			}
			.pad-section{
				padding: 60px 0;
			}
			.servis-wrapper{
				display: flex;
				flex-direction: row;
				gap:  26px;
			}
			.row-item{
				flex: 1;
			}
			.servis{
				display: flex;
				flex-direction: column-reverse;
				gap: 20px;
			}
			.servis-blok{
				display: flex;
				gap: 20px;
				flex-direction:  row-reverse;
			}
			.servis-item{
				flex: 1;
			    padding: 23px 17px;
				display: flex;
				flex-direction: column-reverse;
				gap: 14px;
			    border: 1px solid #ebebeb;
                transition: .3s ease-out all;
				svg{
					width: 50px;
					height: 50px;
					fill: var(--black-color);
				}
			}
			.servis-item:hover,.benefit-item:hover{
				border-color: var(--bg-color-2);
			}
			.box-minimal-divider{
				display: block;
				width: 50px;
				height: 3px;
				transition: 0.2s cubic-bezier(0.55, 0.09, 0.68, 0.53) all;
				background-color:var(--bg-color-2);
			}
			.servis-item:hover .box-minimal-divider{
				width: 100px;
			}
			.servis-text-box{
			   position: relative;
			   display: flex;
			   flex-direction:column;
			   gap: 20px;
			   height: 100%;
			   padding: 60px 35px 55px 45px;
			   margin-right: 40px;
			   background-color: var(--bg-color-2);
			   color: var(--white-color);
			}
			.servis-text-box::before{
				width: 0;
				height: 0;
				border-style: solid;
				content: '';
				right: -20px;
                border-width: 36px 21px 0px 0px;				
				border-color: var(--bg-color-2) transparent transparent transparent;
				
					
				
				top: 75px;
                position: absolute;
			}
			
			.divider-small::after{
                content: "";
				display: inline-block;
				width: 180px;
				height: 1px;
				background: rgba(255, 255, 255, 0.28);
			}
			.servis-text{
				position: relative;
				padding-inline-start: 15px;
			}
			.servis-text::before{
				content: '';
				position: absolute;
				inset-inline-start: 0;
				top: 6px;
				width: 8px;
				height: 8px;
				background:  var(--color-activ);
			}
			.paralax-section{
                position: relative;
                overflow: hidden;
				background-image: url(graphics/bg_q950.jpg);
				background-position: center;
				background-repeat: no-repeat;
				background-size: cover;
			   background-attachment: fixed;
			}
			.price{
				display: flex;
				flex-wrap: wrap;
				gap: 8px;
				margin-top: 40px;
				font-size:26px;
				color: var(--bg-color-2);
				font-weight: 500;
			}
			.flex-col .divider-small::after{
				background: rgb(137, 136, 136, 0.29);
			}
			.bg-wh{
				background-color: var(--section-color);
			}
			
			.section-lg{
				padding: 100px 0;
			}
			.parallax-content{
				position: relative;
                z-index: 1;
			}
			.bg-darkblue-2_1 {
				position: absolute;
				width: 100%;
				height: 100%;
				top: 0;
				left: 0;
				background-color: rgba(39, 82, 124, 0.47);
			}
			.stats-grid{
				display: grid;
				gap: 30px;
				
                grid-template-columns: 1fr 1fr 1fr 1fr;
			}
			.stats-grid_item{				
				color: var(--white-color);
				display: flex;
				flex-direction: column;
				gap: 20px;
				align-items: center;
                text-align: center;
				font-size: 17px;
				
			}
		

			.number{
				font-size: 45px;
				font-weight: 500;
				line-height: 1.3;
			}
			.row{
				display: flex;				
				flex-direction: row-reverse;
			}
			.col-5{
			   flex: 2;
               
				padding-left: 15px;
				padding-right: 15px;
				
			}
			.col-7{
			   flex:3;
               
				padding-left: 15px;
				padding-right: 15px;
				
			}
			.pad-20{
             padding: 20px;
			}
			.flex-col{
				display: flex;
				flex-direction: column;
				gap: 20px;
			}
			.reason{
				position: relative;
				height: 100%;
				font-size: 17px;
				font-weight: 500;
                padding-inline-start: 15px;
			}
			.reason::before{
				position: absolute;
				content: "\2713";
				color:var(--bg-color-2);
				font-size: 15px;
				inset-inline-start: 0;
			}
			.image-group-1 {
			   max-width: 600px;
               margin: 0 auto 13%;
			}
			.image-group-item{
				position: relative;
				z-index: 1;
				transition: all 0.3s ease-in-out;
				display: block;
                overflow: hidden;
				border-radius: 14px;
				box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.13);
				img{
					width: 100%;
					height: 100%;
					object-fit: cover;
				}
			}
			.image-group-1 .image-group-item:nth-child(1) {
				max-width: 83.33333%;
				height: 406px;
			}
			.image-group-1 .image-group-item:nth-child(2) {
				max-width: 53.33333%;
				margin-top: -25%;
				margin-inline-start: 11.66667%;
				height: 258px;
			}
			.image-group-1 .image-group-item:nth-child(3) {
				max-width: 52.33333%;
				margin-top: -68%;
				margin-inline-start: auto;
				height: 321px;
			}
			.image-group-item:hover{
			 transform: translateY(-15px);
			}
			.ma-b{
				margin-bottom: 40px;
			}
			.benefit-item{
				padding: 15px;
				border: 1px solid #ebebeb;

			}
			.benefit-box{
				width: 100%;
				height: 100%;
				display: flex;
				flex-direction: column;
				gap: 30px;
				text-align: center;
			}
			.box-industrial-aside{
				position: relative;
				display: flex;
				align-items: center;
				justify-content: center;
				background: var(--bg-color-2);			
				padding: 20px;
				margin-right: 7px;
				margin-bottom: 7px;
			}
			.box-industrial-aside::before{
				content: '';
				position: absolute;
				top: 7px;
				left: 7px;
				width: 100%;
				height: 100%;
				background: var(--bg-color-2);
				transition: .25s;
				z-index: -1;
				opacity: 0.64;
			}
			.icon-benefit img{
				height: 100px;
				width: 100%;
				object-fit: contain;
			}
			.benefit .stats-grid{
				grid-template-columns: 1fr 1fr 1fr;
			}
			.benefit-item:hover .box-industrial-aside::before{
				transform: translate(-7px, -7px);
			}
			.main-content-wrapper{
				display: flex;
				gap: 30px;
				flex-direction: column-reverse;
			}
			.article-imege{
				display: flex;
				align-items: center;
				justify-content: center;
			}
			.article-imege img{
			object-fit: contain;			
			border-radius: 14px;
			}
			.article-content p{
				margin-bottom: 14px;
				text-indent: 3ch;
			}
			.article-content ul,ol{
				list-style: inside;
				margin: 14px 15px;
			}
			.title-box{
				
				padding-inline-start: 30px;
			}
			.heading-inner{
                position: relative; 
				font-size: inherit; 
				display: inline-block;
				padding-inline-start:  20px;
			}
			
			.heading-inner::before,.heading-inner::after{
				content: '';
				position: absolute;
				top: 50%;
				display: none;
			}
			.heading-inner::before{
				inset-inline-end: 100%;
				margin-top: 50;
				margin: 5px 0 0 11px;
				width: 100vw;
				height: 1px;
				background: var(--bg-color-2);
			}
			.heading-inner::after{
				inset-inline-start: -5px;
				width: 11px;
				height: 11px;
				border-radius: 50%;
				background: var(--bg-color-2);
			}
			.heading-inner_right .heading-inner::before{
				left: 100%;

			}
			.heading-inner_right .heading-inner::after{
				right: -5px;
				left: auto;
			}
			.tarif-wrapper{
				display: flex;
				flex-wrap: wrap;
				gap: 30px;
			}
			.tarif-item{
				flex-grow: 1;
				flex-basis: 350px;
				transition: all 0.3s ease-in-out;
			}
			
			.tarif-box{
				width: 100%;
				height: 100%;
				padding:  50px 30px 30px;
				overflow: hidden;
				display: flex;
				text-align: center;
				flex-direction: column;
				overflow-wrap: break-word;
			}
			.tarif-bg{
				border-radius:14px;
				position: relative;
				z-index: 1;
				color:var(--white-color);
				box-shadow: 0 .2rem 2.8rem rgb(36 36 36 / 10%);
				background-position: center;
				background-repeat: no-repeat;
				background-size: cover;
				transform: scale(1);
				transition: var(--hover-tranz);
			}
			.tarif-bg::before{
				position: absolute;
				top: 0;
				left: 0;
				z-index: -1;
				width: 100%;
				height: 100%;
				content: "";
				background-color:rgba(39, 82, 124, 0.47);
				backdrop-filter: blur( 7px);
				-webkit-backdrop-filter: blur( 7px);
				transition: background 0.3s;
			}
			.rarif-element{
				margin: auto 0 0;
			}
	        .tarif-title{
				font-size: 30px;
				font-weight: 700;
			} 
			.tarif-price{
				font-size: 45px;
				color: var(--color-activ);
                font-weight: 500;
				margin: 26px 0;
			}
			.tarif-list{
				display: flex;
				flex-direction: column;
				gap: 14px;
				list-style: inside; 
				margin-bottom: 15px;
			}
			.tarif-list li{
				font-size: 17px;
			}
			.tarif-list li::marker{
				content: "✸";
				color: var(--color-activ);
			}
			.posit{
				position: relative;
			}
			.svg-tarif{
				position: absolute;
				right: 0;
				top: 0;
				animation: rotateRays 10s linear infinite;
			   svg{
				width: 50px;
				height: 50px;
				fill: var(--bg-color-2);
				stroke:var(--color-activ);
			
			   }

			}
			.tarif-item:hover .tarif-bg{
				transform: scale(1.03);
				box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.5);
			}
			.bottom-footer{
				padding: 15px;			
				background-color: var(--black-color);
			}
			.bottom-footer_copyright{
				display: flex;
				flex-wrap: wrap;
				gap: 8px;
				align-items: center;
				color: #6d7593;
			}
			.form-bg{
				position: relative;
				color: #fff;
				background-position: center;
				background-repeat: no-repeat;
				background-size: cover;
				background-image: url( graphics/bg_q951.jpg);
			}
			.bg-darkblue-1{
				position: absolute;
				width: 100%;
				height: 100%;
				top: 0;
				left: 0;
				background-color: rgba(50, 57, 64, 0.7);
			}
			
			.input-control_component--part,.textarea-control_component--part{
				color: #000;
				background-color: rgba(243, 244, 249, 0.67);
				border-color: transparent;	
				display: block;
				width: 100%;				
				padding: 12px 19px;
				border-radius:3px;
				border: 1px solid #f3f4f9;
				width:100%;
				transition: all 0.2s linear;
			}
			.textarea-control_component--part{
				min-height: 60px;
			}
			.form-check{
				display: flex;
				flex-wrap: wrap;
				font-size: 15px;
				gap: 8px;
				a{
					color: inherit;
				}
			}
			.contact-item{
				flex-grow: 1;
				flex-basis: 250px;
			}
			.cont-box{
				display: flex;
				flex-direction: column;
				gap: 15px;
				color: #fff;
				padding:20px;
				text-align: center;
				font-size: 17px;
				box-shadow: none;
				border-radius: 14px;
				background-color:rgba(39, 82, 124, 0.47);
				backdrop-filter: blur( 7px);
				transform: scale(1);
                transition: var(--hover-tranz);
				-webkit-backdrop-filter: blur( 7px);
				border-bottom: 4px solid var(--white-color);
				h3{
					font-size: 20px;
					font-weight: 500;
				}
			}
			.cont-box a {
				color: inherit;
				word-break: break-all;
				
			}
			.cont-box:hover{
			  transform: scale(1.03);
              box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.5);
			}
			.about-img{
				background-position: center;
				background-repeat: no-repeat;
				background-size: cover;
				min-height: 300px;
				border-radius: 14px;
				background-image: url(graphics/bg_q952.jpg);
			}
			.top-footer{
				color: #fff;
				padding: 40px 0;
				background-color:#040807e8;
			}
			.top-footer_link-box{
				display: flex;
				flex-wrap: wrap;
				gap: 14px;
				align-items: center;
				justify-content: center;

			}
			.top-footer_link{
				color: inherit;
				transition: var(--hover-tranz);
			}
			.top-footer_link:hover,.top-footer_link:focus{
				color: var(--color-activ);
			}.privacy-wrapper{
			word-break: break-word;
			}
			.privacy-wrapper p{
			margin-bottom: 14px;
			text-indent: 3ch; 
			
			}
			.privacy-wrapper h1{
			font-weight: 500;
			text-align: center;
			margin-bottom:  25px;
			}
			.privacy-wrapper h2{
			font-weight: 500;
			text-align: center;
			margin-bottom:20px ;
			}
			.privacy-wrapper table,.privacy-wrapper a{
			word-break: break-word;
			color: inherit;
			}
			.privacy-wrapper li{
				margin: 14px 20px;
				list-style: inside;
			}
			.hadder-lend_box-contakt{
				display: flex;
				flex-wrap: wrap;
				gap: 15px;
				justify-content: space-between;
			}
			.quote-modern{
				position: relative;
				background-color: #fff;
				padding: 35px 30px 40px;
				margin-top: 0;
				margin-left: 21px;				
				height: 100%;
				display: flex;
				gap: 15px;
				transition: var(--hover-tranz);
				flex-direction:  column-reverse;
			}
			.quote-modern::before{
				top: 0;
				left: -21px;
				content: '';
                position: absolute;
				width: 0;
				height: 0;
				border-style: solid;
				border-width: 0 21px 36px 0;
				border-color: transparent #ffffff transparent transparent;
			}
			.avatar-box{
				display: flex;
				gap: 15px;
				flex-wrap: wrap;
			}
			.avatar-img{
				flex:  0 0 auto;
				display: flex;
				align-items: center;
				justify-content: center;
				width: 60px;
				height: 60px;
				overflow: hidden;
				border-radius: 0%;
				img{
					width: 100%;
					height: 100%;
					object-fit: cover;
				}
			}
			.date{
				color: #9a9a9a;
				font-size: 12px;
				line-height: 1.3;
				font-weight: 500;
	            text-transform: uppercase;
			}
			.name{
				font-weight: 500;
				font-size: 19px;
			}
			.job{
				margin-top: 5px;
				line-height: 1.3;
                color: var(--bg-color-2);
			}
			.height{
				height: 100%;
				
			}
			.justify-content{
				justify-content: center;
			}
			.responsiveImage {
				width: 100%;
				height:543px;
				object-fit: contain;
			}
         
           @media screen and (min-width: 480px) {
				.container-wrapper{
					max-width: 450px;
				}
							
			}
			
			@media screen and (min-width: 575px){
				.container-wrapper{
					max-width: 540px;
				}
				.tarif-item:hover{
                  transform: translateY(-15px);
			    }
			}
			@media (max-width: 575px){	
				.responsiveImage {
					height: auto;
				}			
				.hadder-lend_contact ,.hadder-lend_nav-blok{
					flex-direction: column;
					gap: 10px;
				}
				.svg-hero {
					display: none;
				}
				.servis-text-box{
					padding: 50px 15px;
				}
				.stats-grid{
				grid-template-columns:1fr;
			   }
			   .image-group-1{
				display: flex;
				flex-direction: column;
				gap: 30px;
				margin: 0;
			   }
			   .image-group-1 .image-group-item:nth-child(1),.image-group-1 .image-group-item:nth-child(2),.image-group-1 .image-group-item:nth-child(3) {
				max-width: 100%;
                height: 250px;
				margin: 0;
			   }
			   .pad-20{
				padding: 0;
			   }
			   .tarif-box{
				    padding: 50px 15px 30px;
			   }
			   .tarif-price{
				font-size: 30px;
			   }
			   .tarif-title {
				font-size: 25px;
			   }
			   .tarif-list li{
				font-size: 15px;
			   }
			   .top-footer_link-box{
				justify-content: center;
			   }
			   .quote-modern{
				margin-top: 21px;
				margin-left: 0;
			   }
			   .quote-modern::before{
				    left: 0;
					top: -21px;
					width: 0;
					height: 0;
					border-style: solid;
					border-width: 21px 0 0 36px;
					border-color: transparent transparent transparent #ffffff;
			   }
			   .avatar-box{
				flex-direction: column;
				align-items: center;
				text-align: center;
			   }
			   .hero-content_title{
				font-size: 25px;
				text-align: center;
			   }
			   .price {
			   font-size: 20px;
			   }
			   .tarif-item:hover .quote-modern{
                      box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.5);
			    }
				.bottom-footer_copyright{
					justify-content: center;
				}
			}
			
			@media screen and (min-width: 768px) {
				 .container-wrapper{
				max-width: 730px;				
				}			
			}
			@media (max-width: 768px) and (min-width: 575px){
				.hero-content_title{
					font-size: 30px;
				}
			}
			@media (max-width: 768px){	
			  
			  .servis-blok{
				flex-direction: column;
			  }
			  .benefit .stats-grid{
				    grid-template-columns: 1fr;
			  }
			  .hadder-lend_nav-blok{
				justify-content: center;
			  }
			}
			@media (max-width: 992px) and (min-width: 575px){
               .stats-grid{
				grid-template-columns:1fr 1fr;
			   }
				
			}
			 @media screen and (min-width: 992px) {
				.container-wrapper {
				max-width: 960px;
				}

			}
			@media (max-width: 992px){
				.servis-wrapper,.row{
					flex-direction: column;
				}
				.row{
					gap: 30px;
				}
				.col-5,.col-7{
					width: 100%;
					padding: 0;
					margin: 0;
				}
				.hadder-lend_box-contakt{
					align-items: center;
					flex-direction: column;
				}
				.servis-text-box{
					margin: 0;
					margin-bottom: 40px;
				}
				.servis-text-box::before{
					bottom: -32px;
					right:  0;
					top: auto;
					border-width: 0px 21px 36px 0px;
					border-color: transparent var(--bg-color-2) transparent transparent;
				}
			}
			@media (min-width: 1200px){
			.container-wrapper {
			max-width: 1170px;
			}
			}			  
			         
			         
		</style>		
		
		
	</head>

	<body>
	
<header class="hadder-lend">

 <div class="hadder-lend_top">
	<div class="container-wrapper">
		<div class="hadder-lend_box-contakt">
			 
		<a href="./" class="hadder-lend_logo stockuv__section">					
			<img src="logo.png" alt=" " />
			Confortiapgs
		</a>
		</div>		
	</div>
 </div>
 


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-wrapper-classop{
		margin: 0px;
		padding: 0px;
		font-family: 'Jost', sans-serif;
		width: 100%;
		font-size: 16px;
		padding: 336px 0px;
	}
	.bodyClass1-wrapper-classop{
		background: #ffffff;
		color: #ffffff;
	}
	.bodyClass2-wrapper-classop{
		background: #b4a5a5;
		color: #fff;
	}
	.bodyClass3-wrapper-classop{
		background: #fff;
		color: #111;
	}
	.wrapage-block-wrapper-classop{
		background-size: 100%;
		width: 100%;
	}
	.box_main-wrapper-classop{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-wrapper-classop h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-wrapper-classop p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-wrapper-classop{
		text-align: center;
	}
	.mainBlock-wrapper-classop ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-wrapper-classop ul>li span{
		font-weight: bold;
	}
	.mainBlock-wrapper-classop{
		max-width: 823px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 20px;
	}
	.mainBlock-wrapper-classop .cBlock-wrapper-classop{
		text-align: center;
	}

	.bodyClass3-wrapper-classop .mainBlock-wrapper-classop{
		background: none;
		border-top: 2px dotted #b4a5a5;
		border-bottom: 2px dotted #b4a5a5;
	}
	.bodyClass2-wrapper-classop .mainBlock-wrapper-classop{
		background: #161616;
		color: #fff !important;
		box-shadow: 0px 0px 20px #161616;
	}
	.bodyClass2-wrapper-classop .mainBlock-wrapper-classop p{
		color: #fff !important;
	}
	.bodyClass1-wrapper-classop .mainBlock-wrapper-classop{
		background: #00367F;
		color: #ffffff;
		border-left: 1px solid #2F3032;
	}
	.bodyClass1-wrapper-classop .mainBlock-wrapper-classop p{
		color: #ffffff !important;
	}
	.order-wrapper-classop{
		font-size: 20px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-wrapper-classop p{
			padding: 0px 15px;
		  }
		  .box_main-wrapper-classop h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-wrapper-classop{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-wrapper-classop{
			height: 100%;
		}
	}
</style>
<div class="bodyClass2-wrapper-classop" id="mainWrapp-wrapper-classop">


	<div class="wrapage-block-wrapper-classop">
		<div class="box_main-wrapper-classop">
			<div class="mainBlock-wrapper-classop">
				<p>We're truly grateful for your outreach and the confidence you've placed in us. Your support empowers our dedicated team to enhance the caliber of our offerings continually.</p>
<p>Remember, your insights, feedback, and suggestions are invaluable to our growth and evolution. If there's anything on your mind or if you require assistance, please feel free to reach out. Our commitment is to be readily available to assist you.</p>
<p class="cBlock-wrapper-classop">With heartfelt thanks and warm wishes!</p>
			</div>
		</div>
	</div>


</div>



<footer>
	<section class="top-footer">
		<div class="container-wrapper">
			<div class="top-footer_link-box">
				<a class="top-footer_link" href="policy.html"> Privacy policy</a>
				<a class="top-footer_link" href="terms.html"> Terms & Conditions</a>
				<a class="top-footer_link" href="disclaimer.html"> Disclaimer</a>
		    </div>
		</div>
	</section>
	<section class="bottom-footer">
		<div class="container-wrapper">
			<div class="bottom-footer_copyright">	
                <div>Copyright</div>
                <div>&#169;</div>
                <div>2026</div>
                <div>Confortiapgs</div>                   			
            </div>
		</div>
	</section>
</footer>


</body>
</html>

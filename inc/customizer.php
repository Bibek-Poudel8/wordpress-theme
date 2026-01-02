<?php

function wpdevs_customizer($wp_customize){
    //1. copyright section
    $wp_customize -> add_section(
        'sec_copyright',
        array(
            'title'=>__("Copyright Settings","wp-devs"),
            "description"=> __("Copyright Settings","wp-devs")
        )
        );


    $wp_customize -> add_setting(
        'set_copyright',
        array(
            'type'=>"theme_mod",
            'default'=>__("Copyright Bibek Poudel - All Right Reserved","wp-devs"),
            'sanitize_callback'=>"sanitize_text_field"
        )
        );

    $wp_customize -> add_control(
        'set_copyright',
        array(
            'label'=>__('Copyright Information','wp-devs'),
            'description'=>__('please,type your copyright here','wp-devs'),
            'section'=>'sec_copyright',
            'type'=>'text'
        )
        );

// 2. Hero
    $wp_customize -> add_section(
        'sec_hero',
        array(
            'title'=>__("Hero Section","wp-dev")
        )
        );
        //Title
                $wp_customize -> add_setting(
                'set_hero_title',
                array(
                    'type'=>"theme_mod",
                    'default'=>__("Please, Add some title","wp-dev"),
                    'sanitize_callback'=>"sanitize_text_field"
                )
                );

            $wp_customize -> add_control(
                'set_hero_title',
                array(
                    'label'=>__('Hero Title',"wp-dev"),
                    'description'=>__('please,type your Hero title here',"wp-dev"),
                    'section'=>'sec_hero',
                    'type'=>'text'
                )
                );

                //Hero Subtitle
            $wp_customize -> add_setting(
                'set_hero_subtitle',
                array(
                    'type'=>"theme_mod",
                    'default'=>__("Please, Add some subtitle","wp-dev"),
                    'sanitize_callback'=>"sanitize_textarea_field"
                )
                );

            $wp_customize -> add_control(
                'set_hero_subtitle',
                array(
                    'label'=>__('Hero Subtitle',"wp-dev"),
                    'description'=>__('please,type your Hero subtitle here',"wp-dev"),
                    'section'=>'sec_hero',
                    'type'=>'textarea'
                )
                );

        //Button text
            $wp_customize -> add_setting(
                'set_hero_button_text',
                array(
                    'type'=>"theme_mod",
                    'default'=>__("Learn More!","wp-dev"),
                    'sanitize_callback'=>"sanitize_text_field"
                )
                );

            $wp_customize -> add_control(
                'set_hero_button_text',
                array(
                    'label'=>__('Hero Button text',"wp-dev"),
                    'description'=>__('Please type your button text here',"wp-dev"),
                    'section'=>'sec_hero',
                    'type'=>'text'
                )
                );

            //Button Link
            $wp_customize -> add_setting(
                'set_hero_button_link',
                array(
                    'type'=>"theme_mod",
                    'default'=>"#",
                    'sanitize_callback'=>"esc_url_raw"
                )
                );

            $wp_customize -> add_control(
                'set_hero_button_link',
                array(
                    'label'=>__('Hero button link',"wp-dev"),
                    'description'=>__('please,type your button link here',"wp-dev"),
                    'section'=>'sec_hero',
                    'type'=>'url'
                )
                );

        //Hero height

            $wp_customize -> add_setting(
                'set_hero_height',
                array(
                    'type'=>"theme_mod",
                    'default'=>800,
                    'sanitize_callback'=>"absint"
                )
                );

            $wp_customize -> add_control(
                'set_hero_height',
                array(
                    'label'=>__('Hero height',"wp-dev"),
                    'description'=>__('please,type your Hero height here',"wp-dev"),
                    'section'=>'sec_hero',
                    'type'=>'number'
                )
                );

        //Hero Background

            $wp_customize -> add_setting(
                'set_hero_background',
                array(
                    'type'=>"theme_mod",
                    'sanitize_callback'=>"absint"
                )
                );

            $wp_customize ->add_control(new WP_Customize_Media_Control(
                $wp_customize,
                'set_hero_background',
                array(
                    "label" =>__("Hero image","wp-dev"),
                    "section" =>"sec_hero",
                    "mime_type" => "image"

                )
            )

            );
	// 3. Blog
	$wp_customize->add_section( 
        'sec_blog', 
        array(
		    'title' => __('Blog Section',"wp-dev"),
	) );
    
            // Posts per page
            $wp_customize->add_setting( 
                'set_per_page', 
                array(
                    'type' => 'theme_mod',
                    'sanitize_callback' => 'absint'
            ) );

            $wp_customize->add_control( 
                'set_per_page', 
                array(
                    'label' => __('Posts per page',"wp-dev"),
                    'description' => __('How many items to display in the post list?',"wp-dev"),			
                    'section' => 'sec_blog',
                    'type' => 'number'
            ) );

            // Post categories to include
            $wp_customize->add_setting( 
                'set_category_include', 
                array(
                    'type' => 'theme_mod',
                    'sanitize_callback' => 'sanitize_text_field'
            ) );

            $wp_customize->add_control( 
                'set_category_include', 
                array(
                    'label' => __('Post categories to include',"wp-dev"),
                    'description' => __('Comma separated values or single category ID',"wp-dev"),
                    'section' => 'sec_blog',
                    'type' => 'text'
            ) );	

            // Post categories to exclude
            $wp_customize->add_setting( 
                'set_category_exclude', 
                array(
                    'type' => 'theme_mod',
                    'sanitize_callback' => 'sanitize_text_field'
            ) );

            $wp_customize->add_control( 
                'set_category_exclude', 
                array(
                    'label' => __('Post categories to exclude',"wp-dev"),
                    'description' => __('Comma separated values or single category ID',	"wp-dev"),		
                    'section' => 'sec_blog',
                    'type' => 'text'
            ) );

}

add_action('customize_register','wpdevs_customizer');

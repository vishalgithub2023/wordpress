<?php

function custom_theme_setup(){

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus(array(
        'primary-menu' => __('Primary Menu','custom-theme')
    ));
}

add_action('after_setup_theme','custom_theme_setup');


function custom_theme_scripts(){

    wp_enqueue_style(
        'custom-style',
        get_stylesheet_uri()
    );

}

add_action('wp_enqueue_scripts','custom_theme_scripts');

// Custom Post Type

function create_projects_post_type() {

    register_post_type('projects', array(
        'labels' => array(
            'name' => __('Projects'),
            'singular_name' => __('Project')
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => array('title','editor','thumbnail')
    ));

}

add_action('init','create_projects_post_type');


// Custom Post Type Team member 
function create_team_members_post_type() {

    $labels = array(
        'name' => 'Team Members',
        'singular_name' => 'Team Member',
        'add_new' => 'Add New Member',
        'add_new_item' => 'Add Team Member',
        'edit_item' => 'Edit Team Member',
        'new_item' => 'New Team Member',
        'view_item' => 'View Team Member',
        'search_items' => 'Search Team Members'
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'menu_icon' => 'dashicons-groups',
        'supports' => array('title','editor','thumbnail'),
        'has_archive' => true
    );

    register_post_type('team_member', $args);

}

add_action('init', 'create_team_members_post_type');

function team_member_meta_box() {
    add_meta_box(
        'team_member_details',
        'Team Member Details',
        'team_member_meta_callback',
        'team_member',
        'normal',
        'high'
    );
}

add_action('add_meta_boxes', 'team_member_meta_box');


function team_member_meta_callback($post) {
    $fullName =get_post_meta($post->ID,'fullname',true);
    $designation = get_post_meta($post->ID, 'designation', true);
    $image =get_post_meta($post->ID,'image',true);
    $shortBio =get_post_meta($post->ID,'shortbio',true);
    $email = get_post_meta($post->ID, 'email', true);
    $phone = get_post_meta($post->ID, 'phone', true);
    $facebook = get_post_meta($post->ID, 'facebook', true);
    $linkedin = get_post_meta($post->ID, 'linkedin', true);
    $twitter = get_post_meta($post->ID, 'twitter', true);

?>
<p><label>Full Name</label>
<input type ="text" name="fullname" value ="<?php echo esc_attr($fullName); ?>" style="width:100%;">
</p>
<p>
<label>Designation</label><br>
<input type="text" name="designation" value="<?php echo esc_attr($designation); ?>" style="width:100%;">
</p>
<p>
<label>Image</label><br>
<input type="file" name="image" value="<?php echo esc_attr($image); ?>" style="width:100%;">
</p>
<p>
<label>Short Bio</label><br>
<input type="text" name="shortbio" value="<?php echo esc_attr($shortBio); ?>" style="width:100%;">
</p>
<p>
<label>Email</label><br>
<input type="email" name="email" value="<?php echo esc_attr($email); ?>" style="width:100%;">
</p>

<p>
<label>Phone</label><br>
<input type="text" name="phone" value="<?php echo esc_attr($phone); ?>" style="width:100%;">
</p>

<p>
<label>Facebook</label><br>
<input type="text" name="facebook" value="<?php echo esc_attr($facebook); ?>" style="width:100%;">
</p>

<p>
<label>LinkedIn</label><br>
<input type="text" name="linkedin" value="<?php echo esc_attr($linkedin); ?>" style="width:100%;">
</p>

<p>
<label>Twitter</label><br>
<input type="text" name="twitter" value="<?php echo esc_attr($twitter); ?>" style="width:100%;">
</p>

<?php
}


function save_team_member_meta($post_id) {
   if(isset($_POST['fullname']))
        update_post_meta($post_id, 'fullname', $_POST['fullname']);

    if(isset($_POST['designation']))
        update_post_meta($post_id, 'designation', $_POST['designation']);

    if(isset($_POST['image']))
        update_post_meta($post_id, 'image', $_POST['image']);

  if(isset($_POST['shortbio']))
        update_post_meta($post_id, 'shortbio', $_POST['shortbio']);

    if(isset($_POST['email']))
        update_post_meta($post_id, 'email', $_POST['email']);

    if(isset($_POST['phone']))
        update_post_meta($post_id, 'phone', $_POST['phone']);

    if(isset($_POST['facebook']))
        update_post_meta($post_id, 'facebook', $_POST['facebook']);

    if(isset($_POST['linkedin']))
        update_post_meta($post_id, 'linkedin', $_POST['linkedin']);

    if(isset($_POST['twitter']))
        update_post_meta($post_id, 'twitter', $_POST['twitter']);

}

add_action('save_post', 'save_team_member_meta');


function display_team_members() {

$args = array(
    'post_type' => 'team_member',
    'posts_per_page' => -1
);

$query = new WP_Query($args);

$output = '<table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse:collapse;">';

$output .= '
<tr>
<th>Name</th>
<th>Designation</th>
<th>Short Bio</th>
<th>Email</th>
<th>Phone</th>
<th>Facebook</th>
<th>LinkedIn</th>
<th>Twitter</th>
</tr>
';

if($query->have_posts()){

while($query->have_posts()){

$query->the_post();

$name = get_post_meta(get_the_ID(),'fullname',true);
$designation = get_post_meta(get_the_ID(),'designation',true);
$shortbio = get_post_meta(get_the_ID(),'shortbio',true);
$email = get_post_meta(get_the_ID(),'email',true);
$phone = get_post_meta(get_the_ID(),'phone',true);
$facebook = get_post_meta(get_the_ID(),'facebook',true);
$linkedin = get_post_meta(get_the_ID(),'linkedin',true);
$twitter = get_post_meta(get_the_ID(),'twitter',true);

$output .= '<tr>';

$output .= '<td>'.esc_html($name).'</td>';
$output .= '<td>'.esc_html($designation).'</td>';
$output .= '<td>'.esc_html($shortbio).'</td>';
$output .= '<td>'.esc_html($email).'</td>';
$output .= '<td>'.esc_html($phone).'</td>';

$output .= '<td><a href="'.esc_url($facebook).'" target="_blank">Facebook</a></td>';
$output .= '<td><a href="'.esc_url($linkedin).'" target="_blank">LinkedIn</a></td>';
$output .= '<td><a href="'.esc_url($twitter).'" target="_blank">Twitter</a></td>';

$output .= '</tr>';

}

}

$output .= '</table>';

wp_reset_postdata();

return $output;

}

add_shortcode('team_members','display_team_members');
/* =========================
   API FUNCTION
========================= */

function get_posts_from_api($page = 1, $limit = 10){    

$response = wp_remote_get('https://jsonplaceholder.typicode.com/posts');

if(is_wp_error($response)){
    return [];
}

$body = wp_remote_retrieve_body($response);

$data = json_decode($body);

/* pagination logic */

$offset = ($page - 1) * $limit;

$data = array_slice($data, $offset, $limit);
return $data;

}
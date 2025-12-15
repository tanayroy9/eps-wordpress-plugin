<?php

/**
 * Insert a new Token
 *
 * @param  array  $args
 *
 * @return int|WP_Error
 */
function eps_insert_token( $args = [] ) {

    global $wpdb;

        $inserted = $wpdb->insert($wpdb->prefix . 'eps_token', $args);

        if ( ! $inserted ) {
            return 0;
        }

        return $wpdb->insert_id;
    
}

/**
 * Fetch a single info from the DB
 *
 * @param  int $order_id
 *
 * @return object
 */
function eps_get_token( $order_id ) {

    global $wpdb;

    return $wpdb->get_row(  $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}eps_token WHERE order_id = $order_id order by id DESC")  );
}

/**
 * Delete an token
 *
 * @param  int $order_id
 *
 * @return int|boolean
 */
function delete_eps_token( $order_id ) {
    global $wpdb;

    return $wpdb->delete(
        $wpdb->prefix . 'eps_token',
        [ 'order_id' => $order_id ]
    );
}


function insertTransectionInfo( $args = [] ) {

    global $wpdb;

    $order_id = $args['order_id'];
    $customer_account = $args['customer_account'];
    $table_name = $wpdb->prefix . 'eps_transections';
   // $status =  $args['response_description'];
    $query = sprintf("select * from $table_name where order_id = $order_id order by id desc limit 1");
    $data = $wpdb->get_results( $query );
    if (count($data)> 0){

        if($data[0]->response_description != 'Success') {
            //update status...
            $select_data_id = $data[0]->id;
            //execute query....
            $wpdb->update($table_name,$args , array( 'id' => $select_data_id ) );
        }

        // nothing to do....
    
    }
    else {

        $inserted = $wpdb->insert($wpdb->prefix . 'eps_transections', $args);
        if ( ! $inserted ) {
            return 0;
        }
        return $wpdb->insert_id;
    }

    return 0;
}


add_action( 'wp_enqueue_scripts', 'my_custom_enqueue_scripts', 10 );

function my_custom_enqueue_scripts() {
    wp_enqueue_style('jquery-datatables-css','//cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css');
    wp_enqueue_script('jquery-datatables-js','//cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js',array('jquery'));
}


add_action('wp_ajax_eps_transection_endpoint', 'my_custom_ajax_endpoint'); //logged in
add_action('wp_ajax_no_priv_eps_transection_endpoint', 'my_custom_ajax_endpoint'); //not logged in

function my_custom_ajax_endpoint(){

    $response = []; 
    
    //Get WordPress posts - you can get your own custom posts types etc here
    $posts = getTransectionInfo();
    
    //Add two properties to our response - 'data' and 'recordsTotal'
    $response['data'] = !empty($posts) ? $posts : []; //array of post objects if we have any, otherwise an empty array        
    $response['recordsTotal'] = !empty($posts) ? count($posts) : 0; //total number of posts without any filtering applied
    
    wp_send_json($response); //json_encodes our $response and sends it back with the appropriate headers

}

function getTransectionInfo( $args = [] ) {

    global $wpdb;

    $defaults = [
		'number'  => 50000,
		'offset'  => 0,
		'orderby' => 'id',
		'order'   => 'DESC',
	];

	$args = wp_parse_args( $args, $defaults );

	$table_name = $wpdb->prefix . 'eps_transections';

    $query = sprintf( 'SELECT * FROM %s WHERE response_description="Success"', $table_name );

	$query .= sprintf( ' ORDER BY `%1$s` %2$s LIMIT %3$d, %4$d', $args['orderby'], $args['order'], $args['offset'], $args['number'] );

	//phpcs:ignore
	$items = $wpdb->get_results( $query );

	return $items;
}

// Add this to your theme's functions.php or a custom plugin
add_action('woocommerce_payment_complete', 'auto_complete_paid_order');

function auto_complete_paid_order($order_id) {
    if (!$order_id) return;

    $order = wc_get_order($order_id);

    // Only change status if it's a paid order
    if ($order && $order->has_status(array('processing', 'on-hold'))) {
        $order->update_status('completed');
    }
}

function warning_handler($errno, $errstr, $errfile, $errline, array $errcontext = []) { }

  set_error_handler('warning_handler', E_WARNING);


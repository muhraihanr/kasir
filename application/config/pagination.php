<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
|  Pagination default config (Bootstrap 4 style)
| -------------------------------------------------------------------
|  This config file holds the default HTML wrappers for CI pagination.
|  Controller will load this config and only override dynamic values.
*/

$config['full_tag_open']    = '<nav aria-label="Page navigation example"><ul class="pagination">';
$config['full_tag_close']   = '</ul></nav>';

$config['first_link']       = FALSE;
$config['last_link']        = FALSE;

$config['prev_link']        = '&laquo;';
$config['prev_tag_open']    = '<li class="page-item">';
$config['prev_tag_close']   = '</li>';

$config['next_link']        = '&raquo;';
$config['next_tag_open']    = '<li class="page-item">';
$config['next_tag_close']   = '</li>';

$config['cur_tag_open']     = '<li class="page-item active"><a class="page-link" href="#">';
$config['cur_tag_close']    = '</a></li>';

$config['num_tag_open']     = '<li class="page-item">';
$config['num_tag_close']    = '</li>';

$config['attributes']       = array('class' => 'page-link'); // add class to all <a>
$config['use_page_numbers'] = TRUE;
$config['reuse_query_string'] = TRUE; // keep query string on links
$config['per_page']         = 10; // default items per page
$config['num_links']        = 2; // number of "digit" links before/after current page
$config['page_query_string'] = TRUE; // use query string instead of URI segment
$config['query_string_segment'] = 'page'; // query string key for page number

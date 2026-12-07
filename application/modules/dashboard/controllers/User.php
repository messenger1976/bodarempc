<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MX_Controller {
   

    function __construct() {
        parent::__construct();

        $logged_in = $this->session->userdata('logged_in');
        if (!$logged_in) {
            redirect('access/login', 'refresh');
        }

        $language = $this->session->userdata('lang');
        $this->lang->load('dashboard', $language);
        $this->load->library('coop_access');
        $this->coop_access->requireModule('users');
    }

    /*     * ************************** */
    /*     * *** Index Page Of User **** */
    /*     * ************************** */

    public function index() {
        $this->load->view('Dashboard/header');
        $this->load->view('Users/adduser');
        $this->load->view('Dashboard/footer');
    }

    /*     * ************************** */
    /*     * *** Add From Page Of User **** */
    /*     * ************************** */

    public function adduser() {
        $this->load->view('Dashboard/header');
        $this->load->view('Users/adduser');
        $this->load->view('Dashboard/footer');
    }

    /*     * ************************** */
    /*     * *** Adding New User **** */
    /*     * ************************** */

    public function addnewuser() {

        $errors = array();
        $success = array();
        $data = array();

        $this->form_validation->set_rules('fname', 'First Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('phone', 'Phone', 'trim|required|xss_clean');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|xss_clean|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean|matches[conpassword]');
        $this->form_validation->set_rules('conpassword', 'Confirm Password', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $errors['errorFormValidation'] = validation_errors();
            echo json_encode($errors);
        } else {
            $postStr = function ($key) {
                $value = $this->input->post($key);
                return ($value === NULL) ? '' : $value;
            };

            $data['fname'] = $postStr('fname');
            $data['lname'] = $postStr('lname');
            $data['userstatus'] = 'Active';
            $data['username'] = strtolower($data['fname'] . $data['lname']);
            $data['about'] = $postStr('about');
            $data['phone'] = $postStr('phone');
            $data['email'] = $postStr('email');
            $data['password'] = md5($this->input->post('password'));
            $data['position'] = $this->coop_access->normalizeRole($postStr('position'));
            $data['bpdate'] = $postStr('bpdate');
            $data['blood'] = $postStr('blood');
            $data['dob'] = $postStr('dob');
            $data['nationality'] = $postStr('nationality');
            $data['address'] = $postStr('address');
            $data['city'] = $postStr('city');
            $data['country'] = $postStr('country');
            $data['postal'] = $postStr('postal');
            $data['facebook'] = $postStr('facebook');
            $data['twitter'] = $postStr('twitter');
            $data['youtube'] = $postStr('youtube');
            $data['googleplus'] = $postStr('googleplus');
            $data['linkedin'] = $postStr('linkedin');
            $data['pinterest'] = $postStr('pinterest');
            $data['whatsapp'] = $postStr('whatsapp');
            $data['instagram'] = $postStr('instagram');
            $data['cdate'] = date("j F Y");

            /* Uploading Profile Images */
            $imagePath = realpath(APPPATH . '../images/users');
            $profileimage = isset($_FILES['profileimage']['tmp_name']) ? $_FILES['profileimage']['tmp_name'] : '';
            //If Profile Image $profileimage Has Anything Then Continue
            if ($profileimage !== "") {
                $config['upload_path'] = $imagePath;
                $config['allowed_types'] = 'jpg|png|jpeg|gif';
                $config['file_name'] = date('Ymd_his_') . rand(10, 99) . rand(10, 99) . rand(10, 99);
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('profileimage')) {
                    $uploaded_data = $this->upload->data();
                    $data['profileimage'] = $uploaded_data['file_name'];

                    $crop_w = (int) round((float) $this->input->post('width'));
                    $crop_h = (int) round((float) $this->input->post('height'));
                    if ($crop_w > 0 && $crop_h > 0) {
                        $config['image_library'] = 'gd2';
                        $config['source_image'] = $uploaded_data['full_path'];
                        $config['new_image'] = $imagePath . '/crop';
                        $config['quality'] = '100%';
                        $config['maintain_ratio'] = FALSE;
                        $config['width'] = $crop_w;
                        $config['height'] = $crop_h;
                        $config['x_axis'] = (int) $this->input->post('x');
                        $config['y_axis'] = (int) $this->input->post('y');

                        $this->image_lib->clear();
                        $this->image_lib->initialize($config);
                        $this->image_lib->crop();

                        /* Resizing Uploaded Images */
                        $config['source_image'] = $imagePath . '/crop/' . $uploaded_data['file_name'];
                        $config['new_image'] = $imagePath . '/profile';
                        $config['maintain_ratio'] = TRUE;
                        $config['width'] = 250;
                        $config['height'] = 250;

                        $this->image_lib->clear();
                        $this->image_lib->initialize($config);
                        $this->image_lib->resize();

                        /* Deleting Uploaded Image After Croping and Resizing */
                        /* Why Deleting because it's saving space */
                        if (is_file($imagePath . '/crop/' . $uploaded_data['file_name'])) {
                            unlink($imagePath . '/crop/' . $uploaded_data['file_name']);
                        }
                        if (is_file($uploaded_data['full_path'])) {
                            unlink($uploaded_data['full_path']);
                        }
                    }
                } else {
                    $errors['profileimage_error'] = strip_tags($this->upload->display_errors());
                    echo json_encode($errors);
                    return;
                }
            }

            $inserted = $this->db->insert('users', $data);
            if ($inserted == TRUE) {
                $succcess['success'] = "Successfully Inserted";
                echo json_encode($succcess);
            } else {
                $errors['notsuccess'] = 'Opps! Something Wrong';
                echo json_encode($errors);
            }
        }
    }

    /*     * ************************** */
    /*     * *** Displaying All Users **** */
    /*     * ************************** */

    public function allusers() {
        $roles = $this->coop_access->getAvailableRoles();
        $role_filter = trim((string) $this->input->get('role'));
        if ($role_filter !== '' && !in_array($role_filter, $roles, true)) {
            $role_filter = '';
        }

        if ($role_filter !== '') {
            $legacy = array();
            if ($role_filter === 'Staff') {
                $legacy = array('Contributor', 'Contibutor');
            } elseif ($role_filter === 'Viewer') {
                $legacy = array('Subscriber');
            }

            $this->db->group_start()
                ->where('position', $role_filter);
            foreach ($legacy as $legacyRole) {
                $this->db->or_where('position', $legacyRole);
            }
            $this->db->group_end();
        }

        $this->db->order_by('userid', 'DESC');
        $users = $this->db->get('users')->result();

        $data['users'] = $users;
        $data['total_users'] = count($users);
        $data['roles'] = $roles;
        $data['role_filter'] = $role_filter;

        $this->load->view('Dashboard/header');
        $this->load->view('Users/allusers', $data);
        $this->load->view('Dashboard/footer');
    }

    /*     * ************************** */
    /*     * *** Viewing Individual User **** */
    /*     * ************************** */

    public function view() {
        $data['indiUser'] = $this->getIndividual();
        $this->load->view('Dashboard/header');
        $this->load->view('Users/view', $data);
        $this->load->view('Dashboard/footer');
    }

    /*     * ************************** */
    /*     * *** Editing Individual User **** */
    /*     * ************************** */

    public function edit() {
        $data['individual_user'] = $this->getIndividual();
        $this->load->view('Dashboard/header');
        $this->load->view('Users/edit', $data);
        $this->load->view('Dashboard/footer');
    }

    /*     * ************************** */
    /*     * *** Updating Individual User **** */
    /*     * ************************** */

    public function update() {

        $errors = array();
        $success = array();
        $data = array();

        $userID = $this->input->post('userid');
        $email = $this->input->post('email');
        $checked = $this->isEmailUnique($email, $userID);
        if ($checked == TRUE) {
            $this->form_validation->set_rules('fname', 'First Name', 'trim|required|xss_clean|min_length[4]|max_length[12]');
            $this->form_validation->set_rules('phone', 'Phone', 'trim|required|xss_clean');
            $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|xss_clean');
            $this->form_validation->set_rules('password', 'Password', 'trim|xss_clean|min_length[6]|max_length[12]|matches[conpassword]');
            $this->form_validation->set_rules('conpassword', 'Confirm Password', 'trim|xss_clean');
            if ($this->form_validation->run() == FALSE) {
                $errors['errorFormValidation'] = validation_errors();
                echo json_encode($errors);
            } else {
                $postStr = function ($key) {
                    $value = $this->input->post($key);
                    return ($value === NULL) ? '' : $value;
                };

                $data['fname'] = $postStr('fname');
                $data['lname'] = $postStr('lname');
                $data['userstatus'] = 'Active';
                $data['username'] = strtolower($data['fname'] . $data['lname']);
                $data['about'] = $postStr('about');
                $data['phone'] = $postStr('phone');
                $data['email'] = $postStr('email');
                $password = $this->input->post('password');
                if ($password) {
                    $data['password'] = md5($password);
                }
                $data['position'] = $this->coop_access->normalizeRole($postStr('position'));
                $data['bpdate'] = $postStr('bpdate');
                $data['blood'] = $postStr('blood');
                $data['dob'] = $postStr('dob');
                $data['nationality'] = $postStr('nationality');
                $data['address'] = $postStr('address');
                $data['city'] = $postStr('city');
                $data['country'] = $postStr('country');
                $data['postal'] = $postStr('postal');
                $data['facebook'] = $postStr('facebook');
                $data['twitter'] = $postStr('twitter');
                $data['youtube'] = $postStr('youtube');
                $data['googleplus'] = $postStr('googleplus');
                $data['linkedin'] = $postStr('linkedin');
                $data['pinterest'] = $postStr('pinterest');
                $data['whatsapp'] = $postStr('whatsapp');
                $data['instagram'] = $postStr('instagram');
                $data['cdate'] = date("j F Y");

                /* Uploading Profile Images */
                $imagePath = realpath(APPPATH . '../images/users');
                $profileimage = isset($_FILES['profileimage']['tmp_name']) ? $_FILES['profileimage']['tmp_name'] : '';
                //If Profile Image $profileimage Has Anything Then Continue
                if ($profileimage !== "") {
                    $config['upload_path'] = $imagePath;
                    $config['allowed_types'] = 'jpg|png|jpeg|gif';
                    $config['file_name'] = date('Ymd_his_') . rand(10, 99) . rand(10, 99) . rand(10, 99);
                    $this->load->library('upload', $config);
                    if ($this->upload->do_upload('profileimage')) {
                        $uploaded_data = $this->upload->data();
                        $data['profileimage'] = $uploaded_data['file_name'];

                        $crop_w = (int) round((float) $this->input->post('width'));
                        $crop_h = (int) round((float) $this->input->post('height'));
                        if ($crop_w > 0 && $crop_h > 0) {
                            $config['image_library'] = 'gd2';
                            $config['source_image'] = $uploaded_data['full_path'];
                            $config['new_image'] = $imagePath . '/crop';
                            $config['quality'] = '100%';
                            $config['maintain_ratio'] = FALSE;
                            $config['width'] = $crop_w;
                            $config['height'] = $crop_h;
                            $config['x_axis'] = (int) $this->input->post('x');
                            $config['y_axis'] = (int) $this->input->post('y');

                            $this->image_lib->clear();
                            $this->image_lib->initialize($config);
                            $this->image_lib->crop();

                            /* Resizing Uploaded Images */
                            $config['source_image'] = $imagePath . '/crop/' . $uploaded_data['file_name'];
                            $config['new_image'] = $imagePath . '/profile';
                            $config['maintain_ratio'] = TRUE;
                            $config['width'] = 250;
                            $config['height'] = 250;

                            $this->image_lib->clear();
                            $this->image_lib->initialize($config);
                            $this->image_lib->resize();

                            /* Deleting Uploaded Image After Croping and Resizing */
                            /* Why Deleting because it's saving space */
                            if (is_file($imagePath . '/crop/' . $uploaded_data['file_name'])) {
                                unlink($imagePath . '/crop/' . $uploaded_data['file_name']);
                            }
                            if (is_file($uploaded_data['full_path'])) {
                                unlink($uploaded_data['full_path']);
                            }
                        }
                    } else {
                        $errors['profileimage_error'] = strip_tags($this->upload->display_errors());
                        echo json_encode($errors);
                        return;
                    }
                }

                $this->db->where('userid', $userID);
                $updated = $this->db->update('users', $data);
                if ($updated == TRUE) {
                    $succcess['success'] = "Successfully Updated";
                    echo json_encode($succcess);
                } else {
                    $errors['notsuccess'] = 'Opps! Something Wrong';
                    echo json_encode($errors);
                }
            }
        } else {
            $errors['emailexist'] = $email . ' already exist';
            echo json_encode($errors);
        }
    }

    /*     * ************************** */
    /*     * *** Deleting Individual User **** */
    /*     * ************************** */

    public function delete($userID) {
        $this->db->where('userid', $userID);
        $this->db->delete('users');
        redirect('dashboard/user/allusers', 'refresh');
    }

    /*     * ************************** */
    /*     * *** Getting Users By Pagination **** */
    /*     * ************************** */

    public function get_pagi_data($limit, $start) {
        $this->db->order_by("userid", "desc");
        $this->db->limit($limit, $start);
        $query = $this->db->get('users');
        return $query->result();
    }

    /*     * ************************************* */
    /*     * ********** Get Total ********** */
    /*     * ************************************* */

    public function getTotal($table) {
        $query = $this->db->get($table);
        return $query->result();
    }

    /*     * ************************** */
    /*     * *** Getting Individual User **** */
    /*     * ************************** */

    public function getIndividual() {
        $userid = $this->uri->segment(4);
        $query = $this->db->get_where('users', array('userid' => $userid));
        return $query->result();
    }

    /*     * ************************** */
    /*     * *** Checking If User Update Email Is Unique/Duplicate **** */
    /*     * ************************** */

    public function isEmailUnique($email, $userID) {

        $query = $this->db->get_where('users', array('email' => $email));
        if ($query->num_rows() > 0) { //If rows bigger than 0 Email Found
            foreach ($query->result() as $row) {
                $newuserid = $row->userid;
            }
            if ($newuserid == $userID) {
                return TRUE;
            } else {
                return FALSE; // True means unique email 
            }
        } else {
            return True; // True means unique email 
        }
    }

}

<?php
class Admin extends CI_controller
{

    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('user_id') == NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Silahkan login terlebih dahulu!</strong><button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            redirect('auth/login');
        } elseif ($this->session->userdata('level') != 1) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Akses ditolak!</strong> Silahkan login sebagai admin!<button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            redirect('auth/blok');
        }
    }

    public function index()
    {
        $data['title'] = "Home";
        $data['user'] = $this->db->get_where('user', ['user_id' => $this->session->userdata('user_id')])->row_array();

        $this->db->select('beans.bean_name, beans.description, daily_bean.sale_price');
        $this->db->from('beans');
        $this->db->join('daily_bean', 'beans.bean_id = daily_bean.bean_id');
        $this->db->where('daily_bean.sale_price >=', 0);
        $data['daily_bean'] = $this->db->get()->row_array();

        $this->load->view('template/header', $data);
        $this->load->view('template/topbar', $data);
        $this->load->view('admin/home', $data);
        $this->load->view('template/footer');
    }


    public function catalog()
    {
        $data['title'] = 'Catalog';
        $data['user'] = $this->db->get_where('user', ['user_id' => $this->session->userdata('user_id')])->row_array();
        $data['beans'] = $this->db->get('beans')->result_array();

        $this->form_validation->set_rules('bean_name', 'Bean Name', 'trim|required');
        $this->form_validation->set_rules('description', 'Description', 'trim|required');
        $this->form_validation->set_rules('price', 'Price', 'trim|required|numeric');

        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('template/topbar', $data);
            $this->load->view('admin/catalog', $data);
            $this->load->view('template/footer');
        } else {
            $data = [
                'bean_name' => $this->input->post('bean_name'),
                'description' => $this->input->post('description'),
                'price' => $this->input->post('price'),
            ];

            $this->db->insert('beans', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>New Bean</strong> Successfully Added!<button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            redirect('admin/catalog');
        }
    }

    function get_data_catalog($bean_id)
    {
        $data = $this->db->get_where('beans', ['bean_id' => $bean_id])->row_array();
        echo json_encode($data);
    }


    function edit_catalog()
    {
        $this->form_validation->set_rules('edit_bean_name', 'Bean Name', 'required|trim');
        $this->form_validation->set_rules('edit_description', 'Description', 'required|trim');
        $this->form_validation->set_rules('edit_price', 'Price', 'required|trim|numeric');

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Edit failed!</strong> Please check your input.<button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            redirect('admin/catalog');
        } else {
            $bean_id =  $this->input->post('bean_id');
            $data = [
                'bean_name' => $this->input->post('edit_bean_name'),
                'description' => $this->input->post('edit_description'),
                'price' => $this->input->post('edit_price'),
            ];

            $this->db->where('bean_id', $bean_id);
            $this->db->update('beans', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Bean</strong> Successfully Edited!<button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            redirect('admin/catalog');
        }
    }
    function delete_catalog($bean_id)
    {
        $this->db->delete('beans', ['bean_id' => $bean_id]);
        $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Bean</strong> Successfully Deleted!<button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
        redirect('admin/catalog');
    }


    public function distributor()
    {
        $data['title'] = 'Distributors';
        $data['user'] = $this->db->get_where('user', ['user_id' => $this->session->userdata('user_id')])->row_array();
        $data['distributor'] = $this->db->get('distributor')->result_array();

        $this->form_validation->set_rules('distributor_name', 'Distributor Name', 'trim|required');

        if ($this->form_validation->run() == false) {
            $this->load->view('template/header', $data);
            $this->load->view('template/topbar', $data);
            $this->load->view('admin/distributor', $data);
            $this->load->view('template/footer');
        } else {
            $data = [
                'distributor_name' => $this->input->post('distributor_name'),
                'country' => $this->input->post('country'),
                'state' => $this->input->post('state'),
                'city' => $this->input->post('city'),
                'phone' => $this->input->post('phone'),
                'email' => $this->input->post('email'),
            ];

            $this->db->insert('distributor', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>New Distributor Data</strong> Successfully Added!<button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            redirect('admin/distributor');
        }
    }

    function get_data_distributor($distributor_id)
    {
        $data = $this->db->query("SELECT * FROM distributor WHERE distributor_id = '$distributor_id'")->row_array();
        echo json_encode($data);
    }

    function edit_distributor()
    {
        $this->form_validation->set_rules('edit_distributor_name', 'Distributor Name', 'required|trim');
        $this->form_validation->set_rules('edit_country', 'Country', 'required|trim');
        $this->form_validation->set_rules('edit_state', 'State', 'required|trim');
        $this->form_validation->set_rules('edit_city', 'City', 'required|trim');
        $this->form_validation->set_rules('edit_phone', 'Phone', 'required|trim|numeric');
        $this->form_validation->set_rules('edit_email', 'Email', 'required|trim|valid_email');

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Edit Data Failed!</strong> Please check your input.<button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            redirect('admin/distributor');
        } else {
            $distributor_id =  $this->input->post('distributor_id');
            $data = [
                'distributor_name' => $this->input->post('edit_distributor_name'),
                'country' => $this->input->post('edit_country'),
                'state' => $this->input->post('edit_state'),
                'city' => $this->input->post('edit_city'),
                'phone' => $this->input->post('edit_phone'),
                'email' => $this->input->post('edit_email'),
            ];

            $this->db->where('distributor_id', $distributor_id);
            $this->db->update('distributor', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Distributor</strong> was Successfully Updated!<button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            redirect('admin/distributor');
        }
    }

    public function delete_distributor($distributor_id)
    {
        $this->db->delete('distributor', ['distributor_id' => $distributor_id]);
        $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Data Distributor</strong> Successfully Deleted!<button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
        redirect('admin/distributor');
    }



    function orders()
    {
        $data['title'] = 'Orders';
        $data['user'] = $this->db->get_where('user', ['user_id' => $this->session->userdata('user_id')])->row_array();
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');

        $this->db->select('o.order_id, d.distributor_name, b.bean_name, o.order_date, o.quantity, o.price_at_order, o.total_price, o.notes');
        $this->db->from('order_list o');
        $this->db->join('distributor d', 'o.distributor_id = d.distributor_id');
        $this->db->join('beans b', 'o.bean_id = b.bean_id');

        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('o.order_date >=', $start_date);
            $this->db->where('o.order_date <=', $end_date);
        }

        $this->db->order_by('o.order_id', 'ASC');

        $data['orders'] = $this->db->get()->result_array();
        $data['distributor'] = $this->db->get('distributor')->result_array();


        $this->db->select('b.bean_id, b.bean_name, b.price as normal_price, db.sale_price');
        $this->db->select('CASE WHEN db.sale_price IS NOT NULL THEN db.sale_price ELSE b.price END as price_at_order', FALSE);
        $this->db->from('beans b');
        $this->db->join('daily_bean db', 'b.bean_id = db.bean_id AND db.promo_date = CURDATE()', 'left');
        $data['beans'] = $this->db->get()->result_array();


        $this->load->view('template/header', $data);
        $this->load->view('template/topbar', $data);
        $this->load->view('admin/orders', $data);
        $this->load->view('template/footer');
    }


    public function add_order()
    {
        $distributor_id = $this->input->post('distributor_id');
        $bean_id        = $this->input->post('bean_id');
        $quantity       = $this->input->post('quantity');
        $notes          = $this->input->post('notes');

        $this->db->select('b.price as normal_price, db.sale_price');
        $this->db->from('beans b');
        $this->db->join('daily_bean db', 'b.bean_id = db.bean_id AND db.promo_date = CURDATE()', 'left');
        $this->db->where('b.bean_id', $bean_id);
        $bean = $this->db->get()->row_array();

        $price = !empty($bean['sale_price']) ? $bean['sale_price'] : $bean['normal_price'];
        $total_price = $price * $quantity;

        $data = [
            'distributor_id' => $distributor_id,
            'bean_id'        => $bean_id,
            'order_date'     => date('Y-m-d'),
            'quantity'       => $quantity,
            'price_at_order' => $price,
            'total_price'    => $total_price,
            'notes'          => $notes
        ];

        $this->db->insert('order_list', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success">Order berhasil ditambahkan!</div>');
        redirect('admin/orders');
    }


    public function get_data_order($order_id)
    {
        $this->db->select(' o.order_id, o.distributor_id, o.bean_id, o.quantity, o.notes, b.bean_name, b.price as normal_price, db.sale_price ');
        $this->db->from('order_list o');
        $this->db->join('beans b', 'o.bean_id = b.bean_id');
        $this->db->join('daily_bean db', 'b.bean_id = db.bean_id AND db.promo_date = CURDATE()', 'left');
        $this->db->where('o.order_id', $order_id);

        $data = $this->db->get()->row_array();
        echo json_encode($data);
    }


    public function edit_order()
    {
        $this->form_validation->set_rules('edit_distributor_id', 'Distributor', 'required');
        $this->form_validation->set_rules('edit_bean_id', 'Bean', 'required');
        $this->form_validation->set_rules('edit_quantity', 'Quantity', 'required|numeric');

        if ($this->form_validation->run() == false) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger">Edit Order Failed! Check your input.</div>');
            redirect('admin/orders');
        } else {

            $order_id      = $this->input->post('order_id');
            $distributor_id = $this->input->post('edit_distributor_id');
            $bean_id        = $this->input->post('edit_bean_id');
            $quantity       = $this->input->post('edit_quantity');
            $notes          = $this->input->post('edit_notes');

            $this->db->select('b.price as normal_price, db.sale_price');
            $this->db->from('beans b');
            $this->db->join('daily_bean db', 'b.bean_id = db.bean_id AND db.promo_date = CURDATE()', 'left');
            $this->db->where('b.bean_id', $bean_id);
            $bean = $this->db->get()->row_array();

            $price = !empty($bean['sale_price']) ? $bean['sale_price'] : $bean['normal_price'];
            $total_price = $price * $quantity;

            $data = [
                'distributor_id' => $distributor_id,
                'bean_id'        => $bean_id,
                'quantity'       => $quantity,
                'price_at_order' => $price,
                'total_price'    => $total_price,
                'notes'          => $notes
            ];

            $this->db->where('order_id', $order_id);
            $this->db->update('order_list', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Order Successfully Updated!</div>');
            redirect('admin/orders');
        }
    }


    function delete_order($order_id)
    {
        $this->db->delete('order_list', ['order_id' => $order_id]);
        $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Order</strong> Successfully Deleted!<button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
        redirect('admin/orders');
    }


    public function uploads()
    {
        $data['title'] = 'Upload Files';
        $data['user'] = $this->db->get_where('user', [
            'user_id' => $this->session->userdata('user_id')
        ])->row_array();
        $data['upload'] = $this->db->get('upload')->result_array();

        $this->form_validation->set_rules('title', 'Title', 'trim|required');
        $this->form_validation->set_rules('author', 'Author', 'trim|required');

        if ($this->form_validation->run() == false) {

            $this->load->view('template/header', $data);
            $this->load->view('template/topbar', $data);
            $this->load->view('admin/uploads', $data);
            $this->load->view('template/footer');
        } else {
            $config['upload_path']   = './uploads/files/';
            $config['allowed_types'] = 'pdf|doc|docx';
            $config['max_size']      = 10240;
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('file_upload')) {

                $this->session->set_flashdata('message', '<div class="alert alert-danger">' . $this->upload->display_errors() . '</div>');
                redirect('admin/uploads');
            } else {

                $fileData = $this->upload->data();
                $insert = [
                    'title'       => $this->input->post('title'),
                    'author'      => $this->input->post('author'),
                    'file_name'   => $fileData['file_name'],
                    'upload_time'  => date('Y-m-d H:i:s')
                ];

                $this->db->insert('upload', $insert);
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show"> <strong>File successfully uploaded!</strong> </div>');
                redirect('admin/uploads');
            }
        }
    }


    public function delete_file($id)
    {
        $file = $this->db->get_where('upload', ['upload_id' => $id])->row_array();

        if ($file) {
            $path = FCPATH . 'uploads/files/' . $file['file_name'];
            if (file_exists($path)) {
                unlink($path);
            }

            $this->db->delete('upload', ['upload_id' => $id]);
            $this->session->set_flashdata('message', '<div class="alert alert-success">File berhasil dihapus!</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">File tidak ditemukan!</div>');
        }
        redirect('admin/uploads');
    }
}

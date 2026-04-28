<?php
class Home extends CI_controller
{

    public function index()
    {
        $data['title'] = "Home Page";
        $data['rumah'] = $this->db->query("SELECT * FROM rumah ORDER BY id_rumah DESC LIMIT 5")->result_array();

        $this->load->view('home', $data);
    }


    public function detail($id_rumah)
    {
        $data['title'] = "Detail Rumah";
        $data['rumah'] = $this->db->get_where('rumah', ['id_rumah' => $id_rumah])->row_array();

        $this->form_validation->set_rules('nama_customer', 'Nama Customer', 'trim|required');
        $this->form_validation->set_rules('no_tlp', 'Nomor Telepon', 'trim|required');
        $this->form_validation->set_rules('email', 'Email', 'trim|required');

        if ($this->form_validation->run() == false) {
            $this->load->view('detail', $data);
        } else {
            $data = [
                'id_sales' => 1,
                'id_rumah' => $id_rumah,
                'nama_customer' => $this->input->post('nama_customer'),
                'kategori' => 'Cold',
                'no_tlp' => $this->input->post('no_tlp'),
                'email' => $this->input->post('email'),
                'tgl' => date('Y-m-d'),
            ];

            $this->db->insert('customer', $data);
            redirect('home/detail/' . $id_rumah);
        }
    }
}

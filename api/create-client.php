<?php

require_once 'config.php';



$data = json_decode(file_get_contents("php://input"), true);


// FORM DATA

$name       = $data['name'] ?? '';
$mobile     = $data['mobile'] ?? '';
$gender     = $data['gender'] ?? '';
$district   = $data['district'] ?? '';
$status     = $data['status'] ?? 'active';
// $code       = $data['code'] ?? '';
$creator_id=$data['creator_id'] ?? '';
$email      = $data['email'] ?? '';
$age      = $data['age'] ?? '';
$marital_status      = $data['marital_status'] ?? '';
$source      = $data['source'] ?? '';
$date_of_birth= $data['date_of_birth'] ?? '';
$job_title  = $data['job_title'] ?? '';
$tax_id     = $data['tax_id'] ?? '';
$street1    = $data['street1'] ?? '';
$city       = $data['city'] ?? '';
$zip        = $data['zip'] ?? '';
$date_of_birth= $data['date_of_birth'] ?? '';
$country_id = $data['country_id'] ?? 104;
$state_id   = $data['state_id'] ?? null;
$street2 = $data['street2'] ?? '';
$code = generateCode($conn, $state_id, $companyId);

$qr = generateQRCode($mobile);

mysqli_begin_transaction($conn);

try {

    // STEP 1 INSERT PARTNER

    $partnerSql = "
    INSERT INTO partners_partners
    (
    account_type,
     sub_type,
        name,
        email,
        mobile,
       parent_id,
      
        job_title,
          creator_id,
          company_id,
        tax_id,
        street1,
        street2,
        city,
        zip,
        state_id,
        country_id,
        
        created_at
    )
    VALUES
    (
    'individual',
     'customer',
        '$name',
        '$email',
        '$mobile',
       '$companyId',
        
        '$job_title',
        '$creator_id',
        '$companyId',
        '$tax_id',
        '$street1',
         '$street2',
        '$city',
        '$zip',
          '$state_id',
        '$country_id',
      
        NOW()
    )
    ";

    mysqli_query($conn, $partnerSql);

    $partnerId = mysqli_insert_id($conn);


    // STEP 2 INSERT CLIENT

    $clientSql = "
    INSERT INTO clinical_clients
    (
        code,
    qr,
        partner_id,
        gender,
          branch_id,
          date_of_birth,
          age,
        district,
        marital_status,
        status,
      source,
        created_at
    )
    VALUES
    (
          '$code',
    '$qr',
        '$partnerId',
        '$gender',
        '$companyId',
        '$date_of_birth',
        '$age',
        '$district',
        '$marital_status',
        '$status',
        
        '$source',
        
        NOW()
    )
    ";

    mysqli_query($conn, $clientSql);

    //Bank
    $bankSql = "
    INSERT INTO partners_bank_accounts
    (
        account_number ,
    account_holder_name,
        is_active,
        can_send_money,
          creator_id ,
          partner_id ,
          bank_id ,
        created_at
    )
    VALUES
    (
          '$mobile',
          '$name',
          '1',
          '1',
          '1',
          '$partnerId',
          '1',
        
        NOW()
    )
    ";

    mysqli_query($conn, $bankSql);

    mysqli_commit($conn);

    echo json_encode([
        "success" => true,
        "message" => "Client created successfully",
        "partner_id" => $partnerId
    ]);

} catch (Exception $e) {

    mysqli_rollback($conn);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
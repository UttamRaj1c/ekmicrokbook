<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Login and Register 

$routes->get('/sign-in', 'Authentication::signin');
$routes->get('/sign-up', 'Authentication::index');
$routes->get('/home', 'Home::index');
$routes->post('/saveData','Authentication::saveData');
$routes->post('/loginUser','Authentication::loginUser');
$routes->get('/logout', 'AuthController::logout');

// Ajax Call

$routes->post('/check-email', 'AjaxController::checkEmail');
$routes->post('getPrintZoneData', 'AjaxController::getPrintZoneData');
$routes->post('/check-name','AjaxController::checkName');
$routes->post('/updateAddress', 'AjaxController::updateAddress');

//meeting temp

$routes->get('/meetingTempList', 'MeetingTemp::MeetingTempList');
$routes->get('/meeting-tem', 'MeetingTemp::MeetingTemp');
$routes->post('/printZoneData','MeetingTemp::printZoneData');
$routes->get('editTempZone/(:num)', 'MeetingTemp::editTempZone/$1');
$routes->post('updateTempZone', 'MeetingTemp::updatePrintZoneData');
$routes->post('deleteZone/(:num)', 'MeetingTemp::deleteZone/$1');
//$routes->get('/printZoneContent2', 'MeetingTemp::printingZoneContents');
$routes->get('/printZoneContent/(:num)', 'MeetingTemp::printZoneContent/$1');
$routes->post('/saveZoneContent','MeetingTemp::saveZoneContent');
$routes->post('/updateZone','MeetingTemp::updateZone');
$routes->post('deleteTemp/(:num)', 'MeetingTemp::deleteTemp/$1');

// Client Master 

$routes->get('/clientMasterList', 'ClientMasters::clientMastersList');
$routes->get('/clientMaster', 'ClientMasters::clientMasters');
$routes->post('/clientMastersSave', 'ClientMasters::clientMastersSave');
$routes->get('clientMasterView/(:num)', 'ClientMasters::clientMasterView/$1');
$routes->get('clientMasterEdit/(:num)', 'ClientMasters::clientMasterEdit/$1');
$routes->post('/clientMasterUpdate/(:num)', 'ClientMasters::clientMasterUpdate/$1');
$routes->get('clientMasterDelete/(:num)', 'ClientMasters::clientMasterDelete/$1');
$routes->get('complainceDelete/(:num)', 'ClientMasters::complainceDelete/$1');
$routes->get('clAddDelete/(:num)', 'ClientMasters::clAddDelete/$1');
$routes->get('clBankDelete/(:num)', 'ClientMasters::clBankDelete/$1');
$routes->post('/clAdd', 'ClientMasters::clAdd');
$routes->post('/clAddUpdate', 'ClientMasters::clAddUpdate');
$routes->post('/addBankDetails', 'ClientMasters::addBankDetails');
$routes->post('/updateBankDetails', 'ClientMasters::updateBankDetails');
$routes->post('/addComplaince', 'ClientMasters::addComplaince');
$routes->post('/updateComplaince', 'ClientMasters::updateComplaince');
$routes->get('/client/clear-selected', 'ClientMasters::clearSelectedClientId');

$routes->post('/saveClientSelectionSession', 'ClientMasters::saveClientSelectionSession');
$routes->post('/showAddDetails', 'ClientMasters::showAddDetails');
$routes->post('/showCompliances', 'ClientMasters::showCompliance');
$routes->post('/showBankDetails', 'ClientMasters::showBankDetails');
$routes->post('/deleteAdd', 'ClientMasters::deleteAdd');
$routes->post('/deleteBank', 'ClientMasters::deleteBank');
$routes->post('/deleteComp', 'ClientMasters::deleteComp');
$routes->post('/updateAddDetails', 'ClientMasters::updateAddDetails');
$routes->post('/updateComp', 'ClientMasters::updateComp');
$routes->post('/updateBankDetails', 'ClientMasters::updateBankDetails');
$routes->post('/loadClientData', 'ClientMasters::loadClientData');
$routes->post('/saveAddDetails', 'ClientMasters::saveAddDetails');
$routes->post('/saveComp', 'ClientMasters::saveComp');
$routes->post('/saveBankDetails', 'ClientMasters::saveBankDetails');
$routes->get('/clientTypeMaster', 'ClientMasters::clientTypeMasters');
$routes->post('/setSelectedCompany', 'ClientMasters::setSelectedCompany');
$routes->post('/uploadDocFile', 'ClientMasters::uploadDocFile');
$routes->post('/uploadDocFileUpdate', 'ClientMasters::uploadDocFileUpdate');
$routes->post('/fetchUploadedFiles', 'ClientMasters::fetchUploadedFiles');
$routes->post('/deleteUploadedFiles', 'ClientMasters::deleteUploadedFile');
$routes->post('/saveGstDetails', 'ClientMasters::saveGstDetails');
$routes->post('/showGstDetails', 'ClientMasters::showGstDetails');
$routes->post('/updateGstDetails', 'ClientMasters::updateGstDetails');
$routes->post('/deleteGst', 'ClientMasters::deleteGst');
$routes->get('/clientMasterLLP', 'ClientMasters::clientMastersLLP');
$routes->get('/clientMastersPartnership', 'ClientMasters::clientMastersPartnership');
$routes->get('/clientMastersProperitorship', 'ClientMasters::clientMastersProperitorship');
$routes->get('/clientMastersTrust', 'ClientMasters::clientMastersTrust');
$routes->get('/clientTypeMaster', 'ClientMasters::clientTypeMaster');
$routes->post('/createZipFromFiles', 'ClientMasters::createZipFromFiles');
$routes->get('serveZip/(:any)', 'ClientMasters::serveZip/$1');
$routes->post('/clientsDropdown', 'ClientMasters::getClientsDropdown');
$routes->post('/savePartyGroup', 'ClientMasters::savePartyGroup');
$routes->post('/showPartyGroup', 'ClientMasters::showPartyGroup');
$routes->post('/getSubCategories', 'ClientMasters::getSubCategories');
$routes->post('/showClientData', 'ClientMasters::showClientData');
$routes->post('/save-company-by-cin', 'ClientMasters::saveCompanyByCIN');
$routes->post('/compCategoryApi', 'ClientMasters::compCategoryApi');


// Compliance Creation

$routes->get('/complianceCreation', 'ComplianceCreation::complianceCreation');
$routes->post('/addComplianceCreation', 'ComplianceCreation::addComplianceCreation');
$routes->get('complianceCreationEdit/(:num)', 'ComplianceCreation::complianceCreationEdit/$1');
$routes->post('/complianceCreationDetete', 'ComplianceCreation::complianceCreationDetete');
$routes->post('/updateComplianceCreation', 'ComplianceCreation::updateComplianceCreation');
$routes->get('complianceCalendar', 'ComplianceCreation::complianceCalendar');

// Capital Contribution

$routes->get('capitalContribution', 'CapitalContributions::capitalContribution');
$routes->post('/saveCapital', 'CapitalContributions::saveCapital');
$routes->post('/capitalDetete', 'CapitalContributions::capitalDetete');
$routes->post('/updateCapital', 'CapitalContributions::updateCapital');

// Partners

$routes->get('partners', 'PartnersController::partners');
$routes->post('savePartners', 'PartnersController::savePartners');
$routes->post('deletePartners', 'PartnersController::deletePartners');
$routes->get('partnersEdit/(:num)', 'PartnersController::partnersEdit/$1');
$routes->post('updatePartners', 'PartnersController::updatePartners');

// Designated Partners

$routes->get('designatedPartners', 'DesignatedPartners::designatedPartners');
$routes->post('saveDesignated', 'DesignatedPartners::saveDesignated');
$routes->post('deleteDesignated', 'DesignatedPartners::deleteDesignated');
$routes->get('editDesignated/(:num)', 'DesignatedPartners::editDesignated/$1');
$routes->post('updateDesignated', 'DesignatedPartners::updateDesignated');

// Charges LLP

$routes->get('/chargesLLP', 'ChargesLLPController::chargesLLP');
$routes->post('/saveCharge', 'ChargesLLPController::saveCharges');
$routes->post('/deleteCharges', 'ChargesLLPController::deleteCharges');
$routes->get('editCharges/(:num)', 'ChargesLLPController::editCharges/$1');
$routes->post('/updateCharges', 'ChargesLLPController::updateCharges');

// Documents LLp

$routes->get('/documentsLLP', 'DocumentsLLPController::documentsLLP');
$routes->post('/saveDocuments', 'DocumentsLLPController::saveDocument');
$routes->post('/deleteDocuments', 'DocumentsLLPController::deleteDocument');
$routes->get('editDocuments/(:num)', 'DocumentsLLPController::editDocuments/$1');
$routes->post('/updateDocuments', 'DocumentsLLPController::updateDocument');
$routes->post('/upload-files-documents','UploadfilesController::upload_files_documents');
$routes->get('/get-uploaded-files-llp-documents', 'UploadfilesController::get_uploaded_files_llp_documents');
$routes->post('delete-uploaded-llp-document', 'UploadfilesController::delete_uploaded_llp_document');

// Auditors LLP

$routes->get('/auditorsLLP', 'AuditorsLLPController::auditorsLLP');
$routes->post('/saveAuditors', 'AuditorsLLPController::saveAuditors');
$routes->post('/deleteAuditors', 'AuditorsLLPController::deleteAuditors');
$routes->get('editAuditors/(:num)', 'AuditorsLLPController::editAuditors/$1');
$routes->post('/updateAuditors', 'AuditorsLLPController::updateAuditors');
$routes->post('/upload-files-aud-challan','UploadfilesController::upload_files_aud_challan');
$routes->post('/upload-files-aud-challans','UploadfilesController::upload_files_aud_challans');
$routes->get('/get-uploaded-files-aud', 'UploadfilesController::get_uploaded_files_aud');
$routes->post('/delete-uploaded-aud', 'UploadfilesController::delete_uploaded_aud');


// upload files 

$routes->post('/upload-files','UploadfilesController::upload_files');

// Partners for Partnership

$routes->get('partner', 'PartnersPartnership::partner');
$routes->post('savePartner', 'PartnersPartnership::savePartner');
$routes->post('deletePartner', 'PartnersPartnership::deletePartner');
$routes->get('partnerEdit/(:num)', 'PartnersPartnership::partnerEdit/$1');
$routes->post('updatePartner', 'PartnersPartnership::updatePartner');

// Auditors for Partnership

$routes->get('/auditors', 'AuditorsPartnership::auditors');
$routes->post('/saveAuditor', 'AuditorsPartnership::saveAuditor');
$routes->post('/deleteAuditor', 'AuditorsPartnership::deleteAuditor');
$routes->get('editAuditor/(:num)', 'AuditorsPartnership::editAuditor/$1');
$routes->post('/updateAuditor', 'AuditorsPartnership::updateAuditor');
$routes->post('/upload-files-aud-challan','UploadfilesController::upload_files_aud_challan');
$routes->post('/upload-files-aud-challans','UploadfilesController::upload_files_aud_challans');

// Documents for Partnership

$routes->get('/documents', 'DocumentsPartnership::documents');
$routes->post('/saveDocument', 'DocumentsPartnership::saveDocuments');
$routes->post('/deleteDocument', 'DocumentsPartnership::deleteDocuments');
$routes->get('editDocument/(:num)', 'DocumentsPartnership::editDocument/$1');
$routes->post('/updateDocument', 'DocumentsPartnership::updateDocuments');


// Auditors for Properitorship
$routes->get('/auditorsProperitorship', 'AuditorsProperitorship::auditorsProperitorship');
$routes->post('/saveAuditorProperitorship', 'AuditorsProperitorship::saveAuditorProperitorship');
$routes->post('/deleteAuditorProperitorship', 'AuditorsProperitorship::deleteAuditorProperitorship');
$routes->get('editAuditorProperitorship/(:num)', 'AuditorsProperitorship::editAuditorProperitorship/$1');
$routes->post('/updateAuditorProperitorship', 'AuditorsProperitorship::updateAuditorProperitorship');
$routes->post('/upload-files-aud-challan','UploadfilesController::upload_files_aud_challan');
$routes->post('/upload-files-aud-challans','UploadfilesController::upload_files_aud_challans');


// Documents for Properitorship

$routes->get('/documentsProperitorship', 'DocumentsProperitorship::documentsProperitorship');
$routes->post('/saveDocumentProperitorship', 'DocumentsProperitorship::saveDocumentsProperitorship');
$routes->post('/deleteDocumentProperitorship', 'DocumentsProperitorship::deleteDocumentsProperitorship');
$routes->get('editDocumentProperitorship/(:num)', 'DocumentsProperitorship::editDocumentProperitorship/$1');
$routes->post('/updateDocumentProperitorship', 'DocumentsProperitorship::updateDocumentsProperitorship');

// Users Role

$routes->get('/usersRoleList', 'UserRole::userRolesList');
$routes->get('/usersRoleCreate', 'UserRole::userRolesCreate');
$routes->post('/roleSave', 'UserRole::roleSave');
$routes->post('/permissionSave', 'UserRole::permissionSave');
$routes->get('usersRoleEdit/(:num)', 'UserRole::userRolesEdit/$1');
$routes->get('rolePermissionDelete/(:num)', 'UserRole::rolePermissionDelete/$1');
$routes->post('/roleUpdate', 'UserRole::roleUpdate');
$routes->post('/permissionUpdate', 'UserRole::permissionUpdate');

// Users 

$routes->get('/userList', 'UsersController::usersList');
$routes->get('userEdit/(:num)', 'UsersController::usersEdit/$1');
$routes->get('userDelete/(:num)', 'UsersController::usersDelete/$1');
$routes->post('/userUpdate', 'UsersController::usersUpdate');


// Party Group Master

$routes->get('/partyGroupAdd', 'PartyGroupingController::partyGroupAdd');
$routes->post('/partyGroupSave', 'PartyGroupingController::partyGroupSave');
$routes->post('/deleteGroupCate', 'PartyGroupingController::deleteGroupCate');

// Party Group Sub Master

$routes->get('/partyGroupSubAdd', 'PartyGroupSubController::partyGroupSubAdd');
$routes->post('/savePartyGroupSub', 'PartyGroupSubController::savePartyGroupSub');
$routes->post('/deleteGroupSubCate', 'PartyGroupSubController::deleteGroupSubCate');

// Compliance Tracker
$routes->get('/complianceTracker', 'ComplianceTrackerController::complianceTracker');


// Compliance Setup Master 

$routes->get('/complianceSetup', 'ComplianceSetupMaster::complianceSetup');
$routes->post('/saveComplianceSetup', 'ComplianceSetupMaster::saveComplianceSetup');
$routes->post('/deleteComplianceSetup', 'ComplianceSetupMaster::deleteComplianceSetup');
$routes->get('editComplianceSetup/(:num)', 'ComplianceSetupMaster::editComplianceSetup/$1');
$routes->post('/updateComplianceSetup', 'ComplianceSetupMaster::updateComplianceSetup');




// Leads Management

$routes->get('/leadsManagementList', 'LeadsManagementController::leadsManagementLists');
$routes->get('/leadsManagementAdd', 'LeadsManagementController::leadsManagementAdds');
$routes->post('/leadsSave', 'LeadsManagementController::leadsSave');
$routes->post('/filterLeads', 'LeadsManagementController::leadsManagementLists');
$routes->get('leadsEdit/(:num)', 'LeadsManagementController::leadsEdit/$1');
$routes->get('leadsDelete/(:num)', 'LeadsManagementController::leadsDelete/$1');
$routes->post('/leadsUpdate', 'LeadsManagementController::leadsUpdate');

// Director Master
$routes->get('/directorList', 'DirectorController::directorsList');
$routes->get('/directorAdd', 'DirectorController::directorsAdd');
$routes->post('/directorSave', 'DirectorController::directorSave');
$routes->get('/editDirector/(:num)', 'DirectorController::edit/$1');
$routes->get('/deleteDirector/(:num)', 'DirectorController::delete/$1');
$routes->post('updateDirector','DirectorController::update');
$routes->post('/checkDirectorNickName', 'DirectorController::checkDirectorNickName');

$routes->post('/saveDirectorTransactionData', 'DirectorController::saveDirectorTransactionData');
$routes->post('/saveDirectorAddress', 'DirectorController::saveDirectorAddress');


// Shareholders Master
$routes->get('/shareholderList', 'ShareholderController::shareholdersList');
$routes->get('/shareholderAdd', 'ShareholderController::shareholdersAdd');
$routes->post('/shareholderSave', 'ShareholderController::shareholdersave');
$routes->get('/editshareholders/(:num)', 'ShareholderController::edit/$1');
$routes->get('/deleteShareholder/(:num)', 'ShareholderController::deleteShareholder/$1');

//$routes->post('/deleteshareholders', 'ShareholderController::deleteshareholders');
$routes->post('updateshareholders', 'ShareholderController::update');
$routes->post('/checkShareholderNickName', 'ShareholderController::checkShareholderNickName');

$routes->post('/saveDematToSession', 'ShareholderController::saveDematToSession');
$routes->get('/getDematFromSession', 'ShareholderController::getDematFromSession');
$routes->post('/removeDematFromSession', 'ShareholderController::removeDematFromSession');

$routes->post('/saveJointHolder', 'ShareholderController::saveJointHolder');

$routes->post('/saveShareholderTransactionData', 'ShareholderController::saveShareholderTransactionData');
$routes->post('/deleteShareholderTransaction', 'ShareholderController::deleteShareholderTransaction');

$routes->post('/saveShareholderAddress', 'ShareholderController::saveShareholderAddress');


//Capital
$routes->get('/capitalList', 'CapitalController::capitalList');
$routes->get('/capitalAdd', 'CapitalController::capitalAdd');
$routes->post('/clientCapitalSave', 'CapitalController::clientCapitalSave');
$routes->post('/clientAuthCapitalSave', 'CapitalController::clientAuthCapitalSave');
$routes->post('/clientPaidCapitalSave', 'CapitalController::clientPaidCapitalSave');
$routes->post('/deleteAuthCapital', 'CapitalController::deleteAuthCapital');
$routes->post('/deleteClientCapital', 'CapitalController::deleteClientCapital');
$routes->post('/deletePaidCapital', 'CapitalController::deletePaidCapital');
$routes->post('/addCapitalType', 'CapitalController::addCapitalType');
$routes->post('/addCapitalClass', 'CapitalController::addCapitalClass');
$routes->post('/editCapitalClass', 'CapitalController::editCapitalClass');
$routes->post('/clientIssuedCapitalSave', 'CapitalController::clientIssuedCapitalSave');
$routes->post('/deleteIssuedCapital', 'CapitalController::deleteIssuedCapital');
$routes->post('/clientSubscribedCapitalSave', 'CapitalController::clientSubscribedCapitalSave');
$routes->post('/deleteSubscribedCapital', 'CapitalController::deleteSubscribedCapital');
$routes->post('/clientAllottedCapitalSave', 'CapitalController::clientAllottedCapitalSave');
$routes->post('/deleteAllottedCapital', 'CapitalController::deleteAllottedCapital');

$routes->post('/getAuthCapitalDistinctFromAndTo', 'CapitalController::getAuthCapitalDistinctFromAndTo');
$routes->post('/getIssuedCapitalDistinctFromAndTo', 'CapitalController::getIssuedCapitalDistinctFromAndTo');
$routes->post('/getSubscribedCapitalDistinctFromAndTo', 'CapitalController::getSubscribedCapitalDistinctFromAndTo');
$routes->post('/getAllottedCapitalDistinctFromAndTo', 'CapitalController::getAllottedCapitalDistinctFromAndTo');
$routes->post('/getPaidCapitalDistinctFromAndTo', 'CapitalController::getPaidCapitalDistinctFromAndTo');

$routes->post('/getAuthCapitalSaveShare', 'CapitalController::getAuthCapitalSaveShare');
$routes->post('/getCapitalSaveRate', 'CapitalController::getCapitalSaveRate');
$routes->post('/capitalUpdate', 'CapitalController::capitalUpdate');

//charges
$routes->group('', function($routes) {
    $routes->get('chargesList', 'ChargesController::chargesList');
    $routes->post('chargesSave', 'ChargesController::chargesSave');
    $routes->post('deleteCharges', 'ChargesController::deleteCharges');
});

//Documents
$routes->group('', function ($routes) {
    $routes->get('documentsList', 'DocumentsController::documentsList');
    $routes->post('documentsSave', 'DocumentsController::documentsSave');
    $routes->post('deletedocuments', 'DocumentsController::deleteDocuments');
});

//Auditor
$routes->get('/auditorList', 'AuditorController::auditorList');
$routes->get('/auditorAdd', 'AuditorController::auditorAdd');
$routes->post('/auditorSave', 'AuditorController::auditorSave');
$routes->post('/deleteAuditor', 'AuditorController::deleteAuditor');
$routes->post('/auditorAppointmentSave', 'AuditorController::auditorAppointmentSave');
$routes->post('/deleteAuditorAppoinment', 'AuditorController::deleteAuditorAppoinment');
$routes->post('/saveAuditorPartner', 'AuditorController::saveAuditorPartner');
$routes->post('/deleteAuditorPartner', 'AuditorController::deleteAuditorPartner');




// File Upload
$routes->post('/file-delete', 'FileUploaderController::deleteFile');



$routes->group('file-upload', function($routes) {
    $routes->post('', 'FileUploaderController::upload');
    $routes->post('get-attachments', 'FileUploaderController::getAttachments');
    //$routes->post('delete/(:num)', 'FileUploaderController::delete/$1');
    $routes->get('serve/(:any)', 'FileUploaderController::serve/$1');
});


//Minutes Settings
$routes->get('/minutesSettings', 'MinutesSettingsController::index');
$routes->get('/minutes-zone-settings', 'MinutesSettingsController::minutesZoneSettings');
$routes->post('/saveMinutesHeadingZone', 'MinutesSettingsController::saveMinutesZoneHeading');
$routes->post('updateZoneHeadingContent', 'MinutesSettingsController::updateMinutesZoneHeading');
$routes->post('deleteZoneHeadingContent', 'MinutesSettingsController::deleteMinutesZoneHeading');

$routes->post('/saveMinutesZoneDetails', 'MinutesSettingsController::saveMinutesZoneDetails');
$routes->post('updateZoneHeadingContent', 'MinutesSettingsController::updateMinutesZoneHeading');
$routes->post('deleteZoneDetailsContent', 'MinutesSettingsController::deleteZoneDetailsContent');

$routes->post('/saveMinutesZonePresence', 'MinutesSettingsController::saveMinutesZonePresence');
$routes->post('updateZonePresenceContent', 'MinutesSettingsController::updateZonePresenceContent');
$routes->post('deleteZonePresenceContent', 'MinutesSettingsController::deleteZonePresenceContent');

$routes->post('/saveMinutesZoneChairperson', 'MinutesSettingsController::saveMinutesZoneChairperson');
$routes->post('updateZoneChairpersonContent', 'MinutesSettingsController::updateZoneChairpersonContent');
$routes->post('deleteZoneChairpersonContent', 'MinutesSettingsController::deleteZoneChairpersonContent');

$routes->post('/saveMinutesZoneQuorum', 'MinutesSettingsController::saveMinutesZoneQuorum');
$routes->post('updateZoneQuorumContent', 'MinutesSettingsController::updateZoneQuorumContent');
$routes->post('deleteZoneQuorumContent', 'MinutesSettingsController::deleteZoneQuorumContent');

$routes->post('/saveMinutesZoneReadingNotice', 'MinutesSettingsController::saveMinutesZoneReadingNotice');
$routes->post('updateZoneReadingNoticeContent', 'MinutesSettingsController::updateZoneReadingNoticeContent');
$routes->post('deleteZoneReadingNoticeContent', 'MinutesSettingsController::deleteZoneReadingNoticeContent');

$routes->post('/saveMinutesZoneInitiateBusiness', 'MinutesSettingsController::saveMinutesZoneInitiateBusiness');
$routes->post('updateZoneInitiateBusinessContent', 'MinutesSettingsController::updateZoneInitiateBusinessContent');
$routes->post('deleteZoneInitiateBusinessContent', 'MinutesSettingsController::deleteZoneInitiateBusinessContent');

$routes->post('/saveMinutesZoneResolutions', 'MinutesSettingsController::saveMinutesZoneResolutions');
$routes->post('updateZoneResolutionsContent', 'MinutesSettingsController::updateZoneResolutionsContent');
$routes->post('deleteZoneResolutionsContent', 'MinutesSettingsController::deleteZoneResolutionsContent');


$routes->post('/saveMinutesZoneOtherProceeding', 'MinutesSettingsController::saveMinutesZoneOtherProceeding');
$routes->post('updateZoneOtherProceedingContent', 'MinutesSettingsController::updateZoneOtherProceedingContent');
$routes->post('deleteZoneOtherProceedingContent', 'MinutesSettingsController::deleteZoneOtherProceedingContent');

$routes->post('/saveMinutesZoneNoteVoting', 'MinutesSettingsController::saveMinutesZoneNoteVoting');
$routes->post('updateZoneNoteVotingContent', 'MinutesSettingsController::updateZoneNoteVotingContent');
$routes->post('deleteZoneNoteVotingContent', 'MinutesSettingsController::deleteZoneNoteVotingContent');

$routes->post('/saveMinutesZoneConcludingRemarks', 'MinutesSettingsController::saveMinutesZoneConcludingRemarks');
$routes->post('updateZoneConcludingRemarksContent', 'MinutesSettingsController::updateZoneConcludingRemarksContent');
$routes->post('deleteZoneConcludingRemarksContent', 'MinutesSettingsController::deleteZoneConcludingRemarksContent');

//Meetings
$routes->group('', function ($routes) {
    $routes->get('meetingList', 'MeetingsController::meetingList');
    $routes->post('saveMeetingHeading', 'MeetingsController::saveMeetingHeading');
    $routes->post('saveMeetingDetails', 'MeetingsController::saveMeetingDetails');
    $routes->get('meetingsController/getMeetingZoneDetails/(:num)/(:num)', 'MeetingsController::getMeetingZoneDetails/$1/$2');
    $routes->post('saveMeetingPresense', 'MeetingsController::saveMeetingPresense');
   $routes->get('meetingPrint/(:num)', 'MeetingsController::meetingPrint/$1');



});

$routes->post('shortcode/resolve', 'Shortcode::resolve');





// API CONTROLLER START 

$routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
    $routes->get('users', 'UserApi::index');
    $routes->get('users/(:num)', 'UserApi::show/$1');
    $routes->post('users', 'UserApi::create');
    $routes->put('users/(:num)', 'UserApi::update/$1');
    $routes->delete('users/(:num)', 'UserApi::delete/$1');
});












<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 * @version    $Id: Recipient.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Class representing a recipient of a public-key encrypted PDF document.
 *
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 */
class LuxxPDF_Core_SecHandler_PublicKey_Recipient
{
    /**
     * The permissions for this recipient.
     *
     * @var int
     */
    protected $_permissions = 0;

    /**
     * The certificate/public key for this recipient.
     *
     * @var mixed
     * @see http://php.net/manual/en/openssl.certparams.php
     */
    protected $_certificate;

    /**
     * The constructor.
     *
     * @param mixed $certificate The certificate of the recipient. See {@link http://php.net/manual/en/openssl.certparams.php} for further details.
     * @param int $permissions
     */
    public function __construct($certificate, $permissions = 0)
    {
        $this->setPermissions($permissions);
        $this->_certificate = $certificate;
    }

    /**
     * Set the permissions for this recipient.
     *
     * @param int $permissions
     */
    public function setPermissions($permissions)
    {
        $this->_permissions = $permissions &
            (
                LuxxPDF_Core_SecHandler_PublicKey::PERM_OWNER |
                LuxxPDF_Core_SecHandler::PERM_PRINT |
                LuxxPDF_Core_SecHandler::PERM_MODIFY |
                LuxxPDF_Core_SecHandler::PERM_COPY |
                LuxxPDF_Core_SecHandler::PERM_ANNOT |
                LuxxPDF_Core_SecHandler::PERM_FILL_FORM |
                LuxxPDF_Core_SecHandler::PERM_ACCESSIBILITY |
                LuxxPDF_Core_SecHandler::PERM_ASSEMBLE |
                LuxxPDF_Core_SecHandler::PERM_DIGITAL_PRINT
            );
    }

    /**
     * Get the permissions for this recipient.
     *
     * @return int
     */
    public function getPermissions()
    {
        return $this->_permissions;
    }

    /**
     * Get the certificate.
     *
     * @return mixed
     */
    public function getCertificate()
    {
        return $this->_certificate;
    }
}
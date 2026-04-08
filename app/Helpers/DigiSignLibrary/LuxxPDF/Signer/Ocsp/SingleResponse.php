<?php
/**
 * This file is part of the LuxxPDF-Signer Component
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 * @version    $Id$
 */

use LuxxPDF_Signer_Asn1_Time as Time;
use LuxxPDF_Signer_Ocsp_CertId as CertId;

/**
 * Class representing a SingleResponse structure of an OCSP response.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_Ocsp_SingleResponse
{
    /**
     * Certificate status constant.
     *
     * @var int
     */
    const CERT_STATUS_GOOD = 0;

    /**
     * Certificate status constant.
     *
     * @var int
     */
    const CERT_STATUS_REVOKED = 1;

    /**
     * Certificate status constant.
     *
     * @var int
     */
    const CERT_STATUS_UNKNOWN = 2;

    /**
     * The ASN.1 element of the single response.
     *
     * @var LuxxPDF_Signer_Asn1_Element
     */
    protected $_singleResponse;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Signer_Asn1_Element $singleResponse
     */
    public function __construct(LuxxPDF_Signer_Asn1_Element $singleResponse)
    {
        if ($singleResponse->getChildCount() < 3) {
            throw new InvalidArgumentException('Invalid SingleResponse structure.');
        }

        $this->_singleResponse = $singleResponse;
    }

    /**
     * Get the CertId instance of this single response.
     *
     * @return LuxxPDF_Signer_Ocsp_CertId
     */
    public function getCertId()
    {
        return new CertId($this->_singleResponse->getChild(0));
    }

    /**
     * Get the certificate status element.
     *
     * @return bool|LuxxPDF_Signer_Asn1_Element
     * @throws LuxxPDF_Signer_Exception
     */
    protected function _getCertStatus()
    {
        $certStatus = $this->_singleResponse->getChild(1);
        if (
            ($certStatus->getIdent() & LuxxPDF_Signer_Asn1_Element::TAG_CLASS_CONTEXT_SPECIFIC) !==
            LuxxPDF_Signer_Asn1_Element::TAG_CLASS_CONTEXT_SPECIFIC
        ) {
            throw new LuxxPDF_Signer_Exception('Invalid certStatus in SingleResponse structure.');
        }

        return $certStatus;
    }

    /**
     * Get the certificate status.
     *
     * @return int
     * @throws LuxxPDF_Signer_Exception
     */
    public function getCertStatus()
    {
        $certStatus = $this->_getCertStatus();

        // good [0]
        if ($certStatus->getIdent() === LuxxPDF_Signer_Asn1_Element::TAG_CLASS_CONTEXT_SPECIFIC) {
            return self::CERT_STATUS_GOOD;
        }

        return ord(
            $certStatus->getIdent() ^
            (LuxxPDF_Signer_Asn1_Element::TAG_CLASS_CONTEXT_SPECIFIC | LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED)
        );
    }

    /**
     * Get the DateTime value of the "ThisUpdate" field.
     *
     * @return DateTime
     * @throws LuxxPDF_Signer_Exception
     */
    public function getThisUpdate()
    {
        $thisUpdate = $this->_singleResponse->getChild(2);
        if ($thisUpdate->getIdent() !== LuxxPDF_Signer_Asn1_Element::GENERALIZED_TIME) {
            throw new LuxxPDF_Signer_Exception('Invalid thisUpdate type in SingleResponse structure.');
        }

        return Time::decode($thisUpdate);
    }

    /**
     * Get the DateTime value of the "NextUpdate" field.
     *
     * @return bool|DateTime
     */
    public function getNextUpdate()
    {
        $nextUpdate = $this->_singleResponse->getChild(3);
        if ($nextUpdate->getIdent() ===
            (LuxxPDF_Signer_Asn1_Element::TAG_CLASS_CONTEXT_SPECIFIC | LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED)
        ) {
            $nextUpdate = $nextUpdate->getChild(0);

            if (!$nextUpdate || $nextUpdate->getIdent() !== LuxxPDF_Signer_Asn1_Element::GENERALIZED_TIME) {
                return false;
            }

            return Time::decode($nextUpdate);
        }

        return false;
    }

    /* TODO
    public function getRevocationInfo()
    {
        $certStatus = $this->_getCertStatus();
        $status = ord($certStatus->getIdent() ^ LuxxPDF_Signer_Asn1_Element::TAG_CLASS_CONTEXT_SPECIFIC);
        if ($status !== self::CERT_STATUS_REVOKED) {
            return false;
        }

        // TODO
    }
    */
}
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

use LuxxPDF_Signer_X509_Extension_AuthorityInformationAccess as AuthorityInformationAccess;
use LuxxPDF_Signer_X509_Extension_KeyUsage as KeyUsage;
use LuxxPDF_Signer_X509_Extension_BasicConstraints as BasicConstraints;
use LuxxPDF_Signer_X509_Extension_CrlDisributionPoint as CrlDisributionPoint;
use LuxxPDF_Signer_X509_Extension_ExtendedKeyUsage as ExtendedKeyUsage;
use LuxxPDF_Signer_X509_Extension_SubjectKeyIdentifier as SubjectKeyIdentifier;
use LuxxPDF_Signer_X509_Extension_AuthorityKeyIdentifier as AuthorityKeyIdentifier;
use LuxxPDF_Signer_X509_Extension_OcspNoCheck as OcspNoCheck;
use LuxxPDF_Signer_X509_Extension_TimeStamp as TimeStamp;

/**
 * Base class for X509 extensions.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_X509_Extension_Extension
{
    /**
     * The extension OID.
     *
     * @var string
     */
    protected $_oid;

    /**
     * The extension element.
     *
     * Extension  ::=  SEQUENCE  {
     *  extnID      OBJECT IDENTIFIER,
     *  critical    BOOLEAN DEFAULT FALSE,
     *  extnValue   OCTET STRING
     *  -- contains the DER encoding of an ASN.1 value
     *  -- corresponding to the extension type identified
     *  -- by extnID
     *  }
     *
     * @var LuxxPDF_Signer_Asn1_Element
     */
    protected $_extension;

    /**
     * Create an extension instance.
     *
     * @param LuxxPDF_Signer_Asn1_Element $extension
     * @return LuxxPDF_Signer_X509_Extension_AuthorityInformationAccess|LuxxPDF_Signer_X509_Extension_AuthorityKeyIdentifier|LuxxPDF_Signer_X509_Extension_BasicConstraints|LuxxPDF_Signer_X509_Extension_CrlDisributionPoint|LuxxPDF_Signer_X509_Extension_ExtendedKeyUsage|LuxxPDF_Signer_X509_Extension_Extension|LuxxPDF_Signer_X509_Extension_KeyUsage|LuxxPDF_Signer_X509_Extension_OcspNoCheck|LuxxPDF_Signer_X509_Extension_SubjectKeyIdentifier
     */
    public static function create(LuxxPDF_Signer_Asn1_Element $extension)
    {
        $extnID = LuxxPDF_Signer_Asn1_Oid::decode($extension->getChild(0)->getValue());

        switch ($extnID) {
            case AuthorityInformationAccess::OID:
                return new AuthorityInformationAccess($extension);
            case KeyUsage::OID:
                return new KeyUsage($extension);
            case BasicConstraints::OID:
                return new BasicConstraints($extension);
            case CrlDisributionPoint::OID:
                return new CrlDisributionPoint($extension);
            case ExtendedKeyUsage::OID:
                return new ExtendedKeyUsage($extension);
            case SubjectKeyIdentifier::OID:
                return new SubjectKeyIdentifier($extension);
            case AuthorityKeyIdentifier::OID:
                return new AuthorityKeyIdentifier($extension);
            case OcspNoCheck::OID:
                return new OcspNoCheck($extension);
            case TimeStamp::OID:
                return new TimeStamp($extension);
            default:
                return new self($extension);
        }
    }

    /**
     * The constructor.
     *
     * @param LuxxPDF_Signer_Asn1_Element $extension
     */
    public function __construct(LuxxPDF_Signer_Asn1_Element $extension)
    {
        $this->_oid = LuxxPDF_Signer_Asn1_Oid::decode($extension->getChild(0)->getValue());
        $this->_extension = $extension;
    }

    /**
     * Get the OID.
     *
     * @return string
     */
    public function getOid()
    {
        return $this->_oid;
    }

    /**
     * Get the critical flag.
     *
     * @return bool
     */
    public function isCritical()
    {
        if ($this->_extension->getChild(1)->getIdent() === LuxxPDF_Signer_Asn1_Element::BOOLEAN) {
            return $this->_extension->getChild(1)->getValue() !== "\x00";
        }

        return false;
    }

    /**
     * Get the extensions value.
     *
     * @return LuxxPDF_Signer_Asn1_Element
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function getExtensionValue()
    {
        $offset = 1;
        if ($this->_extension->getChild($offset)->getIdent() === LuxxPDF_Signer_Asn1_Element::BOOLEAN) {
            $offset++;
        }

        return LuxxPDF_Signer_Asn1_Element::parse($this->_extension->getChild($offset)->getValue());
    }
}
<?php

namespace Controlroom\Controller;

use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class UserCrudController extends AbstractCrudController
{
    /**
     * Every role a user can have: saving the form drops a role missing from this list.
     */
    private const array ROLES = [
        'Admin' => 'ROLE_ADMIN',
        'Super admin' => 'ROLE_SUPER_ADMIN',
        'Manual checks (/_check/sentry, messenger, oom)' => 'ROLE_MANUAL_CHECKS',
        'Searcher' => 'ROLE_SEARCHER',
        'Poster' => 'ROLE_POSTER',
    ];

    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('User')
            ->setEntityLabelInPlural('Users')
        ;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('name');
        yield EmailField::new('email');
        yield ChoiceField::new('roles')
            ->setChoices(self::ROLES)
            ->allowMultipleChoices()
            ->renderExpanded()
            ->hideOnIndex();
        yield BooleanField::new('verified')->renderAsSwitch(false);
        yield DateTimeField::new('lastLogin');
    }
}

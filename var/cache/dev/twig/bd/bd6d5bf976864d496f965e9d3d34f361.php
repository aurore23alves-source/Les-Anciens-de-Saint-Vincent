<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @Maker/registration/Test.WithoutVerify.tpl.php */
class __TwigTemplate_d74a2193c980753d2ac518b3e712ec64 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/registration/Test.WithoutVerify.tpl.php"));

        // line 1
        yield "<?= \"<?php\\n\" ?>
namespace App\\Tests;

<?= \$use_statements ?>

class RegistrationControllerTest extends WebTestCase
{
    private KernelBrowser \$client;
    private <?= \$repository_class_name ?> \$userRepository;

    protected function setUp(): void
    {
        \$this->client = static::createClient();

        // Ensure we have a clean database
        \$container = static::getContainer();

        /** @var EntityManager \$em */
        \$em = \$container->get(\x27doctrine\x27)->getManager();
        \$this->userRepository = \$container->get(<?= \$repository_class_name ?>::class);

        foreach (\$this->userRepository->findAll() as \$user) {
            \$em->remove(\$user);
        }

        \$em->flush();
    }

    public function testRegister(): void
    {
        // Register a new user
        \$this->client->request(\x27GET\x27, \x27/register\x27);
        self::assertResponseIsSuccessful();
        self::assertPageTitleContains(\x27Register\x27);

        \$this->client->submitForm(\x27Register\x27, [
            \x27registration_form[email]\x27 => \x27me@example.com\x27,
            \x27registration_form[plainPassword]\x27 => \x27password\x27,
            \x27registration_form[agreeTerms]\x27 => true,
        ]);

        // Ensure the response redirects after submitting the form, the user exists, and is not verified
        // self::assertResponseRedirects(\x27/\x27); @TODO: set the appropriate path that the user is redirected to.
        self::assertCount(1, \$this->userRepository->findAll());
    }
}
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Maker/registration/Test.WithoutVerify.tpl.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<?= \"<?php\\n\" ?>
namespace App\\Tests;

<?= \$use_statements ?>

class RegistrationControllerTest extends WebTestCase
{
    private KernelBrowser \$client;
    private <?= \$repository_class_name ?> \$userRepository;

    protected function setUp(): void
    {
        \$this->client = static::createClient();

        // Ensure we have a clean database
        \$container = static::getContainer();

        /** @var EntityManager \$em */
        \$em = \$container->get(\x27doctrine\x27)->getManager();
        \$this->userRepository = \$container->get(<?= \$repository_class_name ?>::class);

        foreach (\$this->userRepository->findAll() as \$user) {
            \$em->remove(\$user);
        }

        \$em->flush();
    }

    public function testRegister(): void
    {
        // Register a new user
        \$this->client->request(\x27GET\x27, \x27/register\x27);
        self::assertResponseIsSuccessful();
        self::assertPageTitleContains(\x27Register\x27);

        \$this->client->submitForm(\x27Register\x27, [
            \x27registration_form[email]\x27 => \x27me@example.com\x27,
            \x27registration_form[plainPassword]\x27 => \x27password\x27,
            \x27registration_form[agreeTerms]\x27 => true,
        ]);

        // Ensure the response redirects after submitting the form, the user exists, and is not verified
        // self::assertResponseRedirects(\x27/\x27); @TODO: set the appropriate path that the user is redirected to.
        self::assertCount(1, \$this->userRepository->findAll());
    }
}
", "@Maker/registration/Test.WithoutVerify.tpl.php", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\vendor\\symfony\\maker-bundle\\templates\\registration\\Test.WithoutVerify.tpl.php");
    }
}

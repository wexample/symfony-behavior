<?php

namespace Wexample\SymfonyBehavior\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Wexample\PhpBehavior\Class\BehaviorValidator;
use Wexample\SymfonyBehavior\Form\DataTransformer\BehaviorTreeTransformer;
use Wexample\SymfonyBehavior\Service\BehaviorCatalogRegistry;
use Wexample\SymfonyForms\Form\Type\TextareaInputType;

/**
 * A tree of decision as a form's field: its JSON, a text, drawn by the editor
 * of symfony-behavior-ds where the page names it (`variant`,
 * `behavior_tree`), as a text elsewhere. Checked against its catalog
 * (`catalog`, BehaviorCatalogRegistry) when sent: each issue said on the
 * field, with where it stands in the tree. Its data is the tree decoded, none
 * for an empty field; what keeps it puts it as its catalog keeps it
 * (`BehaviorCatalogProviderInterface::normalize()`).
 */
class BehaviorTreeInputType extends AbstractType
{
    final public const string VARIANT = 'behavior_tree';

    public function __construct(
        private readonly BehaviorCatalogRegistry $registry,
    ) {
    }

    public function getParent(): string
    {
        return TextareaInputType::class;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addModelTransformer(new BehaviorTreeTransformer());
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setRequired('catalog');
        $resolver->setAllowedTypes('catalog', 'string');
        $resolver->setDefaults([
            'variant' => self::VARIANT,
            'invalid_message' => 'A tree is written in JSON, an object holding its root.',
            'constraints' => fn (Options $options): array => [new Callback(function (?array $tree, ExecutionContextInterface $context) use ($options): void {
                if (null === $tree) {
                    return;
                }

                foreach ((new BehaviorValidator($this->registry->get($options['catalog'])->getCatalog()))->issues($tree) as $issue) {
                    $context->buildViolation(('' === $issue->path ? '' : $issue->path.' — ').$issue->message)
                        ->setCode($issue->code)
                        ->addViolation();
                }
            })],
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'behavior_tree_input';
    }
}

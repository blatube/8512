type InformaticsQuestionOption = {
  label: string,
  value: number,
}

export type InformaticsQuestion = {
  id: number,
  answers: number[],
  category_id: number,
  options: InformaticsQuestionOption[],
  type: 'single' | 'multiple',
  title: string,
};

export type InformaticsCategory = {
  id: string,
  title: string,
  count: number,
}
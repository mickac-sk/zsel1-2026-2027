class Stos<T>
{
    private List<T> elementy = new List<T>();

    public int Liczba
    {
        get { return elementy.Count; }
    }

    public bool Pusty
    {
        get { return Liczba == 0; }
    }

    public void Poloz(T x)
    {
        elementy.Add(x);
    }

    public T Zdejmij()
    {
        if (Pusty)
        {
            Console.WriteLine("Stos jest pusty");
            throw new InvalidOperationException("Stos jest pusty");
        }

        T gora = elementy[Liczba - 1];
        elementy.RemoveAt(Liczba - 1);
        return gora;
    }

    public T Podejrzyj()
    {
        if (Pusty)
        {
            Console.WriteLine("Stos jest pusty");
            throw new InvalidOperationException("Stos jest pusty");
        }

        return elementy[Liczba - 1];
    }
}

class Program
{
    static void Main()
    {
        // 1, "Jan", 'c'
        Stos<int> stosInt = new Stos<int>();

        Stos<object> stosWszytkiego = new Stos<object>();

        stosWszytkiego.Poloz(1);
        stosWszytkiego.Poloz("Jan");
        stosInt.Poloz(1);
        // stosInt.Poloz("Jan");
    }
}